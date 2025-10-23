var adminChatbot = (function () {
    var loading = false
    var initEdit = function() {
        loading = false
        $('#chatbot_submit').unbind('click');
        $('#chatbot_submit').click(function () {
        if (loading) {
            return
        }
        loading = true
        $.ajax({ 
            type: 'POST', 
            url: $('#chatbot_form').attr('action'), 
            data: $('#chatbot_form').serialize(), 
            dataType: 'json',
            success: function (data) {
                console.log(data);
                if (data.status){
                    location.reload();
                }
                else{
                $('#chatbot_form #errors').html('');
                    adminCore.setMessageError($('#chatbot_form #errors'),data.messages);
                }
            }
        }).done(function( data ) {
                loading = false
            });
        });
    }
    return {
        initEdit: initEdit
    };
})();
