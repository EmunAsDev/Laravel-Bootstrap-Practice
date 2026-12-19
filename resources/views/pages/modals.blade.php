
@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="row">
        <h2>Standard Modals</h2>
        <div class="col-md-6">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#normalModal">
                Open Modal
            </button>

            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdropModal">
                Open Modal Static Back
            </button>
        </div>
    </div>
    <div class="row mt-3">
        <div class="col-md-6">
            <h2>Vertically Centered</h2>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#normalCenteredModal">
                Open Centered Modal
            </button>

            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdropCenteredModal">
                Open Centered Modal Static Back
            </button>
        </div>
    </div>
    <div class="row mt-3">
        <div class="col-md-6">
            <h2>Scrollable Body Centered Modal</h2>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#scrollableBodyCenteredModal">
                Open Scrollable Body Modal
            </button>

            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#scrollableBodyStaticBackdropCenteredModal">
                Open Scrollable Body Static Modal
            </button>
        </div>
    </div>
    <div class="row mt-3">
        <h2>Pop Overs and ToolTip</h2>
        <div class="col-md-6">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#popAndToolTipModal">
                Open Popover and Tooltip Modal
            </button>
        </div>
    </div>

    {{-- Normal Modal --}}
    <div class="modal fade" id="normalModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Normal Modal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Hello! This is my first Bootstrap modal.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                    <button type="button" class="btn btn-primary">
                        Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Static Backdrop Modal --}}
    <div class="modal fade" id="staticBackdropModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Static Backdrop Modal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Static Backdrop Modal
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                    <button type="button" class="btn btn-primary">
                        Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Normal Centered Modal --}}
    <div class="modal fade" id="normalCenteredModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Normal Modal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Hello! This is my first Bootstrap modal.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                    <button type="button" class="btn btn-primary">
                        Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Static Backdrop Centered Modal --}}
    <div class="modal fade" id="staticBackdropCenteredModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Static Backdrop Modal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Static Backdrop Modal
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                    <button type="button" class="btn btn-primary">
                        Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Scrollable Body --}}
    <div class="modal fade" id="scrollableBodyCenteredModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Normal Modal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="height:120px">
                    This is some placeholder content to show the scrolling behavior for modals. We use repeated line breaks to demonstrate how content can exceed minimum inner height, thereby showing inner scrolling. When content becomes longer than the predefined max-height of modal, content will be cropped and scrollable within the modal.

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                    <button type="button" class="btn btn-primary">
                        Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="scrollableBodyStaticBackdropCenteredModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Static Scrollable Modal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="height:120px">
                    This is some placeholder content to show the scrolling behavior for modals. We use repeated line breaks to demonstrate how content can exceed minimum inner height, thereby showing inner scrolling. When content becomes longer than the predefined max-height of modal, content will be cropped and scrollable within the modal.

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                    <button type="button" class="btn btn-primary">
                        Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="popAndToolTipModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Popovers and Tooltips</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <h2>Popovers</h2>
                    <button type="button" class="btn btn-primary" data-bs-toggle="popover" data-bs-placement="right" title="Popover Title" data-bs-content="This is a Bootstrap popover inside a modal.">
                        Click Me for Popover
                    </button>

                    <h2>Tooltips</h2>
                    <button type="button" class="btn btn-success" data-bs-toggle="tooltip" data-bs-placement="top" title="Popover Title" data-bs-content="Tooltip on top.">
                        Top
                    </button>
                    <button type="button" class="btn btn-info" data-bs-toggle="tooltip" data-bs-placement="right" title="Popover Title" data-bs-content="Tooltip on right.">
                        Right
                    </button>
                    <button type="button" class="btn btn-warning" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Popover Title" data-bs-content="Tooltip on bottom.">
                        Bottom
                    </button>
                    <button type="button" class="btn btn-danger" data-bs-toggle="tooltip" data-bs-placement="left" title="Popover Title" data-bs-content="Tooltip on left.">
                        Left
                    </button>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>
                    <button type="button" class="btn btn-primary">
                        Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
    @vite('resources/js/pages/modal.js')
@endpush
