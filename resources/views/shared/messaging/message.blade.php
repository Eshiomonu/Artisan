@extends('shared.layouts.users')
@section('content')

    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area">
        <h1>Messages</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="#">Home</a></li>
            <li class="item"><a href="#">Dashboard</a></li>
            <li class="item">Messages</li>
        </ol>
    </div>
    <!-- End Breadcrumb Area -->

    <!-- Start Messages Area -->
    <div class="chat-content-area">
        <div class="sidebar-left">
            <div class="sidebar">
                <div class="sidebar-content d-flex chat-sidebar" data-simplebar="init">
                    <div class="simplebar-wrapper" style="margin: 0px;">
                        <div class="simplebar-height-auto-observer-wrapper">
                            <div class="simplebar-height-auto-observer"></div>
                        </div>
                        <div class="simplebar-mask"><div class="simplebar-offset" style="right: -20px; bottom: 0px;">
                            <div class="simplebar-content-wrapper" style="height: 100%; padding-right: 20px; padding-bottom: 0px; overflow: hidden scroll;">
                                <div class="simplebar-content" style="padding: 0px;">
                    <div class="chat-menu">
                        <label class="d-block list-group-label mt-0">Chats</label>
                        <ul class="list-group list-group-user list-unstyled mb-0 list-group">
                            @foreach($candidates as $row)
                                <li class="list-group-item list-group-item-dark cursor-pointer user-list" data-id="{{ $row->id }}">
                                    <div class="d-flex align-items-center">
                                        <div class="user-name">
                                            <h6>{{$row->full_name}}</h6>
{{--                                            <div id="{{ $row->id }}-status" class="offline-status">Offline</div>--}}
                                        </div>
                                    </div>
                                    <hr />
                                </li>
                          @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>

<div class="content-right">
    <div class="chat-area">
        <div class="chat-list-wrapper">
            <div class="chat-list">
                <div class="chat-list-header">
                    <div class="header-left d-flex align-items-center">
{{--                        @if(!empty(Auth::user()->profile_image))--}}
                            <div class="avatar me-3 flex-grow-1">
{{--                                <img src="{{asset('profile/photo/'.Auth::user()->id.'/'.Auth::user()->profile_image)}}"  width="70" height="70" class="rounded-circle" alt="image">--}}
{{--                                <span class="status-online"></span>--}}
                                <div class="start-head"></div>
                                    <div class="chat-session">
                                        <div class="chat-container" id="chat-container">
                                        </div>
                                        <form id="chat-form">
                                            <div class="form-group d-flex mt-3 maz-border-radius">
                                                <input type="text" id="message" name="message" placeholder="Enter Message" class="border-0 flex-grow-1" style="outline: none" required>
                                                <button class="default-btn border-0" >Send <i class="ri-send-plane-2-fill"></i></button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
{{--                            @else--}}
{{--                                <div class="avatar me-3">--}}
{{--                                    <img src="{{asset('icon_02.jpeg')}}"  width="70" height="70" class="rounded-circle" alt="image">--}}
{{--                                    <span class="status-online"></span>--}}
{{--                                </div>--}}
{{--                            @endif--}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    <!-- Start Messages Area -->


@endsection
