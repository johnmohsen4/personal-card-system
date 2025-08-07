<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Card;
use App\Models\User;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Http\Request;

class CardController extends Controller
{
    public function index()
    {
        // If admin, show all cards, else only show user's cards
        if (Auth::user()->permission_id == 1 ){
            $cards = Card::all();
        } else {
            $cards = Card::where('user_id', Auth::id())->get();
        }

        return view('index', ['cards' => $cards]);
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

        if ($request->hasFile('Company_Logo')) {
            $image = $request->file('Company_Logo');
            $path = $image->store('images', 'public');
            $card->Company_Logo = $path;
        }

        $card->save();

        if (Auth::user()->permission_id == 1) {
            return redirect('/cards')->with('success', 'Card added successfully!');
        } else {
            return redirect('/user')->with('success', 'Card added successfully!');
        }
    }

    public function edit($id)
    {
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
        $card = Card::findOrFail($id);
        $card->delete();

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
        $cards = Card::where('user_id', $user->id)->get();
        $qrCode = QrCode::size(120)->generate(route('user', ['id' => $user->id]));
        return view('user', compact('user', 'cards', 'qrCode'));
    }
};