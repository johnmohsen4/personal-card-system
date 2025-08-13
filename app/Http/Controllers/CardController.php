<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Card;
use App\Models\User;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Http\Request;
use App\Helpers\SystemLogHelper;
use App\Models\SystemLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;



class CardController extends Controller
{
        public function index()
        {
            if (Auth::user()->permission_id == 1) {
                $cards = Card::all();
                $users = User::all();
                $logs = SystemLog::with('user')->latest()->get();
            } else {
                $cards = Card::where('user_id', Auth::id())->get();
                $users = collect();
                $logs = collect(); 
            }
            $usersToDelete = User::where('permission_id', 2)->get([
            'id',
            'name',
            'email'
        ]);

            return view('index', compact('cards','users','logs','usersToDelete'));
        }

    public function create()
    {
        $users = User::all();
      
        return view('addnewcard', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Name' => 'required',
            'Company'=> 'required',
            'Position'=> 'required',
            'Email'=> 'required|email',
            'Phone'=> 'required',
            'Address'=>'required',
            'user_id' => 'required|exists:users,id',
        ]);
        $card = new Card();
        $card->Name = $request->Name;
        $card->Company = $request->Company;
        $card->Position = $request->Position;
        $card->Email = $request->Email;
        $card->Phone = $request->Phone;
        $card->Address = $request->Address;
        $card->user_id = $request->user_id;
        $card->is_disabled = false;



        if ($request->hasFile('Company_Logo')) {
            $image = $request->file('Company_Logo');
            $path = $image->store('images', 'public');
            $card->Company_Logo = $path;
        }

        $card->save();
        

        $cardUrl= route('card.scan', $card->id);

            $qrCodePath = 'qrcodes/card_' . $card->id . '.png';
            $result = Builder::create()
            ->writer(new PngWriter())
            ->data($cardUrl)
            ->size(size: 300)
            ->margin(10)
            ->build();

        $result->saveToFile(storage_path('app/public/' . $qrCodePath));

        // Save the QR code path to the card
        $card->qr_code_path = $qrCodePath;
        $card->save();


        SystemLogHelper::logAction("Created card {$card->id}");

        if (Auth::user()->permission_id == 1) {
            return redirect('/cards')->with('success', 'Card added successfully!');
        } else {
            return redirect('/user')->with('success', 'Card added successfully!');
        }
    }

    public function edit($id)
    {
        if (!Auth::user()->can_edit) {
          return redirect()->back()->with('error', 'You do not have permission to edit cards.');
        }
        $card = Card::findOrFail($id);
        return view('edit', compact('card'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'Name' => 'required',
            'Company' => 'required',
            'Position' => 'required',
            'Email' => 'required|email',
            'Phone' => 'required',
            'Address' => 'required',
        ]);
        $card = Card::findOrFail($id);
        $card->Name = $request->Name;
        $card->Company = $request->Company;
        $card->Position = $request->Position;
        $card->Email = $request->Email;
        $card->Phone = $request->Phone;
        $card->Address = $request->Address;

        if ($request->hasFile('Company_Logo')) {
            $image = $request->file('Company_Logo');
            $path = $image->store('images', 'public');
            $card->Company_Logo = $path;
        }

        $card->save();
        
        
        SystemLogHelper::logAction("Updated card {$card->id}");


        $user = User::find($card->user_id);
        if ($user){
            $user->email = $request->Email;
            $user->name = $request->Name;
            $user->save();
        }

        if (Auth::user()->permission_id == 1) {
            return redirect('/cards')->with('success', 'Card updated successfully!');
        } else {
            return redirect('/user')->with('success', 'Card updated successfully!');
        }
    }

    public function destroy($id)
    {
        $user = Auth::user();
       
        if(!$user->can_delete){
            return redirect()->back()->with('error', 'You do not have permission to delete cards.');
        }

        $card = Card::findOrFail($id);
        $card->delete();

        SystemLogHelper::logAction("Deleted card : {$card->id}");


        if (Auth::user()-> permission_id == 1) {
            return redirect('/cards')->with('success', 'Card deleted successfully!');
        } else {
            return redirect('/user')->with('success', 'Card deleted successfully!');
        }
    }

    public function admin()
    {
        $users = User::all();
        return view('index', compact('users'));
    }

    public function user()
    {
        $user = Auth::user();
        // Show only enabled cards
        $cards = Card::where('user_id', $user->id)
        ->where('is_disabled', 0)
        ->get();
        return view('user', compact('user', 'cards',));
    }


    public function createForUser()
{
    if (!Auth::user()->can_add) {
        return redirect()->back()->with('error', 'You do not have permission to add cards.');
    }
    return view('addnewcarduser');
}

public function storeForUser(Request $request)
{
    $validated = $request->validate([
        'Name' => 'required|string|max:255',
        'Company' => 'required|string|max:255',
        'Position' => 'nullable|string|max:255',
        'Email' => 'nullable|email',
        'Phone' => 'nullable|string|max:20',
        'Address' => 'nullable|string|max:255',
        'Company_Logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    if ($request->hasFile('Company_Logo')) {
        $validated['Company_Logo'] =
        $request->file('Company_Logo')->store('logos', 'public');
    }

    $validated['user_id'] = Auth::id();

    $card = Card::create($validated);

    // Generate QR code
    $cardUrl = route('card.scan', $card->id);
    $result = Builder::create()
        ->writer(new PngWriter())
        ->data($cardUrl)
        ->size(size: 300)
        ->margin(10)
        ->build();

    $qrCodePath = 'qrcodes/card_' . $card->id . '.png';
    $result->saveToFile(storage_path('app/public/' . $qrCodePath));

    $card->qr_code_path = $qrCodePath;
    $card->save();

    SystemLogHelper::logAction("Created card with Card ID: {$card->id}");
    return redirect()->route('user')->with('success', 'Card added successfully.');
}
 public function downloadCardPdf($id)
    {
        $card = Card::findOrFail($id);
        $qrPath = storage_path('app/public/' . $card->qr_code_path);
        $logoPath = storage_path('app/public/' . ltrim($card->Company_Logo, '/'));
        $pdf = Pdf::loadView('cards.card_pdf', compact('card', 'qrPath', 'logoPath'))
        ->setPaper('a4', 'portrait');
        return $pdf->download("card_{$card->id}.pdf");
    }
public function toggleCardStatus($id)
{
    $card = Card::findOrFail($id);
    $card->is_disabled = !$card->is_disabled;
    $card->save();

    // Log the action
    SystemLogHelper::logAction("Changed status for Card ID: {$card->id}");

    return back()->with('success', 'Card status updated successfully.');
}

public function scan($id)
{
    $card = Card::find($id);
    $logoPath = storage_path('app/public/' . ltrim($card->Company_Logo, '/'));
    // If missing or disabled  -> show " unavailable "
    if (!$card || $card->is_disabled) {
        return response()->view('cards.unavailable',  compact('card'),404);
    }
    // otherwise show the card page (view name example: cards.show)
    return view('cards.show', compact('card', 'logoPath'));
}
};
