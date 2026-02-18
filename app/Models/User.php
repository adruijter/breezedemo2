<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'rolename'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function sp_GetAllUsersPaged($request, $user_Id):LengthAwarePaginator
    {
        $page    = max(1, (int) $request->query('page', 1));
        $perPage = 2;

        //$sortKey = $request->query('sort', 'rolename'); // default
        //$sortDir = strtoupper($request->query('dir', 'ASC'));

        // Optioneel: bijv. ingelogde user uitsluiten
        //$excludeId = auth()->id(); // of null

    
    
    
        $result = DB::select('CALL sp_GetAllUsersPaged(:id,
                                                       :page,
                                                       :per_page,
                                                       @total)', 
                                                       ['id' => $user_Id,
                                                        'page' => $page,
                                                        'per_page' => $perPage]);

        // 2) total
        $total = (int) (DB::selectOne('SELECT @total AS total')->total ?? 0);
        
        // echo "totaal" . $total;

        return new LengthAwarePaginator(
            $result,
            $total,
            $perPage,
            $page,
            [
                'path'  => request()->url(),
                'query' => request()->query(), // behoud sort/page params
            ]
        ); 
    }

    public function sp_GetUserById($user_Id)
    {
        $result = DB::selectOne('CALL sp_GetUserById(:id)', ['id' => $user_Id]);

        return $result;
    }

    public function sp_GetAllUserroles()
    {
        $result = DB::select('CALL Sp_GetAllUserroles()');
        return $result;
    }

    public function sp_UpdateUser($id, $name, $email, $rolename)
    {
        // dd($id, $name, $email, $rolename);
        $result = DB::selectOne('CALL Sp_UpdateUser(:id, :name, :email, :rolename)', [
            'id' => $id,
            'name' => $name,
            'email' => $email,
            'rolename' => $rolename
        ]);
    }

    public function sp_DeleteUser($userId)
    
    {
        $result = DB::selectOne('CALL sp_DeleteUser(:userId)', [
            'userId' => $userId
        ]);

        return $result->affected;
    }
}
