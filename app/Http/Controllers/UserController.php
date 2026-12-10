<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class UserController extends Controller
{
    public function index() { $members = User::where('role','nasabah')->latest()->paginate(15); return view('members.index',compact('members')); }
    public function create() { return view('members.form',['member'=>new User]); }
    public function store(Request $request)
    {
        $data=$request->validate(['name'=>'required|string|max:255','email'=>'required|email|unique:users,email','phone'=>'nullable|string|max:20','address'=>'nullable|string','password'=>'required|string|min:8']);
        $data['password']=Hash::make($data['password']); $data['role']='nasabah'; User::create($data);
        return to_route('members.index')->with('success','Nasabah berhasil ditambahkan.');
    }
    public function edit(User $member) { abort_unless($member->role==='nasabah',404); return view('members.form',compact('member')); }
    public function update(Request $request, User $member)
    {
        abort_unless($member->role==='nasabah',404);
        $data=$request->validate(['name'=>'required|string|max:255','email'=>'required|email|unique:users,email,'.$member->id,'phone'=>'nullable|string|max:20','address'=>'nullable|string','password'=>'nullable|string|min:8']);
        if (empty($data['password'])) unset($data['password']); else $data['password']=Hash::make($data['password']);
        $member->update($data); return to_route('members.index')->with('success','Data nasabah berhasil diperbarui.');
    }
    public function toggleStatus(User $member)
{
    abort_unless($member->role === 'nasabah', 404);

    $member->update([
        'is_active' => !$member->is_active
    ]);

    $status = $member->is_active ? 'diaktifkan' : 'dinonaktifkan';

    return to_route('members.index')
        ->with('success', "Akun nasabah berhasil $status.");
}
    public function destroy(User $member) { abort_unless($member->role==='nasabah',404); if($member->deposits()->exists() || $member->redemptions()->exists()) return back()->withErrors(['delete'=>'Nasabah memiliki riwayat transaksi dan tidak dapat dihapus.']); $member->delete(); return back()->with('success','Nasabah berhasil dihapus.'); }
}
