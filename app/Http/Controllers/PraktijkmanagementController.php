<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Symfony\Polyfill\Intl\Idn\Idn;

class PraktijkmanagementController extends Controller
{
    private $userModel;
    
    
    public function __construct(User $userModel)
    {
        // $this->userModel = new User();
        $this->userModel = $userModel;
    }

    public function manageUserroles(Request $request)
    {
        // Het Id dat we meegeven wordt niet meegenomen in de select. Alle andere gebruikers wel.
        $users = $this->userModel->sp_GetAllUsersPaged($request, Auth::id());
 
        //  var_dump($users);

        // De return waarde voor de view
        return view('Praktijkmanagement.userroles', [
            'title' => 'Gebruikersrollen',
            'users' => $users
        ]);
    }

    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // View
        return view('Praktijkmanagement.index', [
            'title' => 'Praktijkmanagement Home'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Haalt de gebruiker op die een wijziging krijgt.
        $user = $this->userModel->sp_GetUserById($id);

        // Haalt alle gebruikersrollen op voor de select
        $userroles = $this->userModel->sp_GetAllUserroles();
        
        return view('Praktijkmanagement.edit', [
            'title' => 'Wijzig de gebruikersrol',
            'user'  => $user,
            'userroles' => $userroles
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // dd($request->all());

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'email' => ['required', 'string', 'max:255'],
            'rolename' => ['required', 'string']
        ]);

        // dd($validated);

        $affected = $this->userModel->sp_UpdateUser(
            $id,
            $validated['name'],
            $validated['email'],
            $validated['rolename']
        );

        if ($affected === 0){
            return back()->with('error', 'Er is niets gewijzigd of error bestaat niet');
        }

        return redirect()->route('praktijkmanagement.userroles')
                         ->with('success', 'User succesvol bijgewerkt');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $userId)
    {

        $result = $this->userModel->sp_DeleteUser($userId);

        if ($result > 0) {
            return redirect()->route('praktijkmanagement.userroles')
                             ->with('success', 'User is succesvol verwijdert');
        }

        return redirect()->route('praktijkmanagement.userroles')
                             ->with('error', 'User is niet verwijdert');
    }

}
