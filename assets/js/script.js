jQuery(document).ready(function ($) {

    //input , textarea on input
    let selector = 'textarea[name="tell_us_about_care"]';

    let tooltiphtml = `
    <div class="tooltip_wrap">
        <span class="tooltip_btn">Help</span>
        <ul>
            <li class="grammer_on_click" data-type="grammer_check">
                Check Grammer
            </li>
            <li class="suggestion_on_click" data-type="enhance_check">
                Enhance
            </li>
        </ul>
    </div>
    `;
    $(selector).parent().append(tooltiphtml);

    // ==========
    $(document).on('click', '.grammer_on_click, .suggestion_on_click', function (e) {
        
        let t = $(this);

        let input_text = t.closest('.jet-form-builder__field-wrap').find(selector).val();
        let type = t.data('type');
        
        $.ajax({
            type: 'POST',
            url: local.ajax_url,
            data: {
                'action': 'input_api_handler',
                'input_text' : input_text,
                'type' : type
            },
            success: function (response) {
                console.log(response);
            },
            error: function (xhr, status, error) {
                console.error("AJAX Error:", error);
            },
        });

    });


});