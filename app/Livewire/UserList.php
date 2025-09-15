<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;

class UserList extends Component
{

    use WithPagination;

    public $search = '';
    // public $activeUsers;

    // #[On('user-created')]

    // public function updateList($user = null){
    //     // dd($user);
    // }

    public function mount($search){
        $this->search = $search;
        ($this->users);
        // $this->activeUsers = User::latest()->get();
    }
    // public function update(){
    //     $this->users;
    // }
    #[Computed(persist:true)]
    public function users(){
        return User::latest()->where('name', 'like', "%{$this->search}%")->paginate(4);
    }
    // public function placeholder(){
    //     return view('placeholder');
    // }
    public function render()
    {
        // $users = User::latest()
        // ->where('name', 'like', "%{$this->search}%")
        // ->paginate(4);
        return view('livewire.user-list');
    }
    public function updatingSearch() {
        $this->resetPage(); // Reset pagination saat search berubah
    }
}
