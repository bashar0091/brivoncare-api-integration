<?php
// Exit if accessed directly.
if (! defined('ABSPATH')) {
    exit;
}

class BVC_Api_Intg_Ajax
{
    public function __construct()
    {
        add_action('wp_ajax_input_api_handler', [$this, 'handle_input_api_request']);
        add_action('jet-form-builder/custom-action/profile_bio_generator', array($this, 'bio_creation'), 10, 2);
    }

    public function handle_input_api_request()
    {
        $input_text = isset($_POST['input_text']) ? sanitize_text_field($_POST['input_text']) : '';
        $type = isset($_POST['type']) ? sanitize_text_field($_POST['type']) : '';

        $api_key = "api-Key";

        $prompt = '';
        if ($type == 'grammer_check') {
            $prompt = 'You are a professional English writing assistant. Polish the text below by fixing grammar, Do not change the meaning, tone, style, or any proper nouns. Return only the corrected text, without any explanations, extra words, or stylistic improvements.';
        } elseif ($type == 'enhance_check') {
            $prompt = 'You are a professional English proofreader, editor, and style enhancer. Carefully correct all grammatical, punctuation, and spelling mistakes in the text below. Also, improve sentence structure, readability, and natural flow while keeping the original meaning and tone intact. Do not add explanations.';
        }

        $response = wp_remote_post('https://api.openai.com/v1/chat/completions', array(
            'headers' => array(
                'Content-Type'  => 'application/json',
                'Authorization' => 'Bearer ' . $api_key,
            ),
            'body' => json_encode(array(
                'model' => 'gpt-4o-mini',
                'messages' => array(
                    array(
                        'role' => 'user',
                        'content' => "$prompt\n\nText: '$input_text'"
                    )
                ),
                'max_tokens' => 200,
                'temperature' => 0.7
            )),
            'timeout' => 30,
        ));

        if (is_wp_error($response)) {
            wp_send_json_error([
                'error' => $response->get_error_message()
            ]);
        }

        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        if (isset($data['choices'][0]['message']['content'])) {
            $result = trim($data['choices'][0]['message']['content']);
            wp_send_json_success(['output' => $result]);
        } else {
            wp_send_json_error(['error' => 'Invalid API response', 'raw' => $data]);
        }

        wp_die();
    }

    public function bio_creation($record, $handler)
    {
        $target_form_id = 1881;
        $form_id = null;
        if (is_object($record) && method_exists($record, 'get_form_id')) {
            $form_id = $record->get_form_id();
        } elseif (is_array($record) && isset($record['form_id'])) {
            $form_id = $record['form_id'];
        }

        if ($form_id != $target_form_id) {
            return;
        }

        echo '<pre>';
        print_r($record);
        echo '</pre>';
    }
}
