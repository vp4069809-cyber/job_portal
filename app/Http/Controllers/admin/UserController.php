<?php

namespace App\Http\Controllers\admin;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(){
        $users = User::orderBy('created_at','DESC')->paginate(5);

        return view('admin.users.list',[
            'users' => $users,
        ]);
    }

    public function Edit($id){
        $user = User::findOrFail($id);
        return view('admin.users.edit',[

            'user' => $user,

            ]);
    }

    public function update(Request $request,$id){
        // $id = Auth::user()->id;
        $validator = Validator::make($request->all(),[
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email,'.$id.',id',
        ]);


        if($validator->passes()){
            
            $user = User::find($id);
            $user->name = $request->name;
            $user->email = $request->email;
            $user->mobile = $request->mobile;
            $user->designation = $request->designation;
            $user->save();

            session()->flash('success','User information updated successfully');
              return response()->json([
                'status' => true,
                'errors' =>[],
            ]);

        }else{
            return response()->json([
                'status' => false,
                'errors' =>$validator->errors(),
            ]);
        }
    }

    public function destroy(Request $request){
        $id = $request->id;
        $user = User::find($id);
        if($user == null){
            session()->flash('error', 'user not found');
            return response()->json([
                'status' => false,
            ]);
        }

        $user->delete();
        session()->flash('success','user deleted successfully');
        return response()->json([
            'status' => true,
        ]);
    }
}
