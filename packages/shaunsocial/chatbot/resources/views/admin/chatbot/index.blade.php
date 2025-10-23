@extends('shaun_core::admin.layouts.master')

@section('content')
<div class="admin-card has-table">
    <div class="admin-card-top">
        <h5 class="admin-card-top-title">{{__('Chatbot Providers')}}</h5>
    </div>    
    <div class="admin-card-body table-responsive">
        <table class="admin-table table table-hover">
            <thead>
                <th>
                    {{__('Name')}}
                </th>                
                <th>
                    {{__('Default')}}
                </th>
                <th style="width: 15%;">
                    {{__('Action')}}
                </th>
            </thead>
            <tbody id="chatbot_list">
                @foreach ($chatbots as $chatbot)
                <tr data-id="{{$chatbot->id}}">
                    <td>
                       {{$chatbot->name}}
                    </td>
                    <td>
                        @if ($chatbot->is_default)
                            {{__('Yes')}}
                        @else
                            {{__('No')}}
                        @endif
                    </td>
                    <td class="actions-cell">
                        <a class="admin_modal_ajax" href="javascript:void(0);" data-url="{{route('admin.chatbot.edit',$chatbot->id)}}">{{__('Edit')}}</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@stop

@push('scripts-body')
<script src="{{ asset('admin/js/chatbot.js') }}"></script>
<script src="{{ asset('admin/js/translation.js') }}"></script>
@endpush