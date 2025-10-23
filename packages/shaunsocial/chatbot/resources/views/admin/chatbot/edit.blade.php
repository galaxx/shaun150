<header class="modal-card-head">
    <p class="modal-card-title">{{$title}}</p>
</header>
<section class="modal-card-body">        
    <div class="card-content">
        <form id="chatbot_form" method="post" action="{{ route('admin.chatbot.store')}}" onsubmit="return false;">
            <div id="errors"></div>
            {{ csrf_field() }}
            <input type="hidden" name="id" value="{{ $chatbot->id }}" />
            <div class="form-group">
                <label class="control-label">{{__('Name')}}</label>
                <input class="form-control" name="name" value="{{$chatbot->name }}" type="text">
            </div>
            <div class="form-group">
                <label class="control-label">{{__('Description')}}</label>
                <textarea class="form-control" name="description" readonly>{{$chatbot->getTranslatedAttributeValue('description') }}</textarea>
                <a class="help admin_modal_ajax" href="javascript:void(0);" data-url="{{ route('admin.translation.edit_model',[$chatbot->getTable(),'description',$chatbot->id])}}">{{__('Translate')}}</a>
            </div>
            @includeIf('shaun_chatbot::admin.partial.chatbot.'.$chatbot->key, ['config' => $chatbot->getConfig()])

            <div class="form-group">
                <label class="control-label">{{__('Default')}}</label>           
                <div class="form-check form-switch">
                    <input id="is_default" class="form-check-input" name="is_default" @if ($chatbot->is_default) onclick="return false;" @endif type="checkbox" {{old('is_default',$chatbot->is_default) ? 'checked' : ''}} value="1">
                </div>  
            </div>
        </form>
    </div>
</section>
<footer class="modal-card-foot">
    <button class="btn-filled-blue" id="chatbot_submit">{{__('Submit')}}</button>
    <button class="btn-filled-white modal-close">{{__('Cancel')}}</button>
</footer>
<script>
    adminChatbot.initEdit();
</script>