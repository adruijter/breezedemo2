<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>


    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
    <div class="container d-flex justify-content-center">
        <div class="col-md-10">        
        
            <h2 class="my-3">{{ $title }}</h2>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Sluiten"></button>
                </div>
                <meta http-equiv="refresh" content="3;url={{ route('praktijkmanagement.userroles') }}">
                @elseif (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Sluiten"></button>
                </div>
                <meta http-equiv="refresh" content="3;url={{ route('praktijkmanagement.userroles') }}">
            @endif

             <div class="my-3 d-flex gap-3">   
                {{-- <a href="{{ route('praktijkmanagement.create') }}" class="btn btn-primary btn-sm">Nieuwe User</a> --}}
                {{-- <a href="{{ route('welcome') }}" class="btn btn-secondary btn-sm me-auto">Terug</a> --}}
            </div>

        
            <table class="table table-striped table-bordered align-middle shadow-sm table-fixed">
                <colgroup>
                    <col style="width: 18%;">  {{-- Naam --}}
                    <col style="width: 30%;">  {{-- Email --}}
                    <col style="width: 18%;">  {{-- Gebruikersrol --}}
                    <col style="width: 13%;">  {{-- Verwijder --}}
                    <col style="width: 11%;">  {{-- Wijzig --}}
                    <col style="width: 10%;">  {{-- Details --}}
                </colgroup>

                <thead>
                    <tr>
                        <th>Naam</th>
                        <th>Email</th>
                        <th>Gebruikersrol</th>
                        <th class="text-center">Verwijder</th>
                        <th class="text-center">Wijzig</th>
                        <th class="text-center">Details</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user) 
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }} </td>
                            <td>{{ $user->rolename }} </td>
                        <td class="text-center">
                                <form action="{{ route('praktijkmanagement.destroy', $user->id) }}" method="POST" 
                                    onsubmit="return confirm('Weet je zeker dat je deze user wilt verwijderen?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Verwijderen</button>
                                </form>
                            </td>
                         
                            <td class="text-center">
                                <form action="{{ route('praktijkmanagement.edit', $user->id) }}" method="POST">
                                    @csrf
                                    @method('POST')
                                    <button type="submit" class="btn btn-success btn-sm">Wijzig</button>
                                </form>
                            </td> 
                            <td class="text-center">
                                <form action="{{ route('praktijkmanagement.show', $user->id) }}" method="POST">
                                    @csrf
                                    @method('GET')
                                    <button type="submit" class="btn btn-warning btn-sm">Details</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">Geen allergenen beschikbaar</td>
                        </tr>  
                    @endforelse  
                </tbody>
            </table>
            <div class="d-flex justify-content-end mt-4">
                {{ $users->links() }}
            </div>
            {{-- @dump(get_class($users))  --}}
        </div>
    </div>

</x-app-layout>