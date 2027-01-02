@extends('layouts.dashboard-shell')

@section('title', 'Add Vehicle | Nyasudi Automotive')
@section('page-title', 'Add Vehicle')

@section('content')

<div class="mx-auto max-w-4xl rounded-xl bg-white p-6 shadow-sm md:p-8">

    <h2 class="mb-6 text-2xl font-bold">Register a Vehicle</h2>

    @if($errors->any())
        <div class="mb-6 rounded-lg bg-red-50 p-4 text-red-700">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('dealer.vehicles.store') }}"
          enctype="multipart/form-data">
        @csrf

        @include('dealers.vehicles._form')

        <button type="submit"
                class="mt-6 rounded-lg bg-orange-500 px-6 py-3 font-semibold text-white">
            Submit Vehicle
        </button>
    </form>

</div>

@endsection