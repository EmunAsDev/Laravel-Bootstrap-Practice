@extends('layouts.app')

@section('content')

{{-- <div class="container mt-5">

    <h2 id="title">JavaScript Practice</h2>

    <p id="message">Hello! Welcome to JavaScript.</p>

    <button id="changeText" class="btn btn-primary">
        Click Me
    </button>
</div> --}}

{{-- <div class="container mt-5">
    <h2 id="title">Button Practice</h2>

    <button id="myButton" class="btn btn-primary">
        Click Me
    </button>
</div> --}}

    <div class="container mt-5">
        <div class="row ">
            <div class="col-md-12 d-flex justify-content-center align-items-center flex-column">
                <h2 id="setCounter">0</h2>
                <p>Interactive counter demonstration</p>
            </div>
            <div class="col-md-12 d-flex justify-content-center align-items-center flex-row gap-2">
                <button id="decrementButton" class="btn btn-danger">Decrement</button>
                <button id="incrementButton" class="btn btn-success">Increment</button>
            </div>
            <div class="col-md-12 d-flex justify-content-center align-items-center flex-column">
                <button id="resetButton" class="btn btn-secondary mt-3">Reset</button>
            </div>
        </div>
    </div>


@endsection

@push('scripts')
    @vite('resources/js/pages/practice.js')
@endpush
