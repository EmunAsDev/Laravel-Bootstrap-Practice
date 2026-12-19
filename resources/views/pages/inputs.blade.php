@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>Inputs</h1>
    <div class="row g-4">
        <div class="col-md-6">
            <form>
                <div class="mb-3">
                    <label for="username" class="form-label">Username:</label>
                    <input type="text" id="username" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password:</label>
                    <input type="password" id="password" class="form-control">
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <form>
                <div class="mb-3">
                    <label for="disable" class="form-label">Disable Input:</label>
                    <input type="text" id="disabled" class="form-control" disabled>
                </div>

                <div class="mb-3">
                    <label for="readonly" class="form-label">Read Only Input:</label>
                    <input type="text" id="readonly" class="form-control" readonly  >
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <form>
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address:</label>
                    <input type="email" id="email" class="form-control" placeholder="name@example.com">
                </div>
                <div class="mb-3">
                    <label for="exampleFormControlTextarea1" class="form-label">Example textarea</label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <form>
                <div class="mb-3">
                    <label for="username" class="form-label">Sizing Sample Large:</label>
                    <input type="text" id="username" class="form-control form-control-lg">
                </div>
                <div class="mb-3">
                    <label for="username" class="form-label">Sizing Sample Default:</label>
                    <input type="text" id="username" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="username" class="form-label">Sizing Sample Small:</label>
                    <input type="text" id="username" class="form-control form-control-sm">
                </div>
            </form>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <form>
                <div class="mb-3">
                    <label class="formfile" for="formfile">Form File</label>
                    <input class="form-control" type="file">
                </div>

                <div class="mb-3">
                    <label class="formfile" for="formfilemultiple">Form File Multiple</label>
                    <input class="form-control" type="file" multiple>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
