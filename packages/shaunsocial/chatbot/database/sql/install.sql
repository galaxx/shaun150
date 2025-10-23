INSERT INTO `{prefix}permission_groups` (`name`, `key`, `order`, `package`, `created_at`, `updated_at`) VALUES
('Chatbot', 'chatbot', (SELECT MAX(p.`order`) + 1 FROM `{prefix}permission_groups` as p), 'shaun_chatbot', NOW(), NOW());

INSERT INTO `{prefix}permissions` (`name`, `key`, `is_support_guest`, `group_id`, `created_at`, `updated_at`, `type`, `is_support_moderator`, `order`, `description`) VALUES
('Maximum number of message can ask the chatbot per day (0 is unlimited)','chatbot.limit_message_per_day',0,(SELECT `id` FROM `{prefix}permission_groups` WHERE `key` = 'chatbot'), NOW(), NOW(), 'number', 0,(SELECT MAX(p.`order`) + 1 FROM `{prefix}permissions` AS p), ''),
('Maximum number of characters that can be sent per message (0 is unlimited)','chatbot.character_max',0,(SELECT `id` FROM `{prefix}permission_groups` WHERE `key` = 'chatbot'), NOW(), NOW(), 'number', 0,(SELECT MAX(p.`order`) + 1 FROM `{prefix}permissions` AS p), ''),
('Manage Chatbot', 'admin.chatbot.manage', 0, 1, NOW(), NOW(), 'checkbox', 1, 28, '');

INSERT INTO `{prefix}translations` (`table_name`, `column_name`, `foreign_key`, `locale`, `value`) VALUES
('permissions', 'message_error', (SELECT `id` FROM `{prefix}permissions` WHERE `key` = 'chatbot.limit_message_per_day') ,'en', "You can send up to [x] messages per day, please contact admin for more details."),
('permissions', 'message_error', (SELECT `id` FROM `{prefix}permissions` WHERE `key` = 'chatbot.character_max') ,'en', "You are allowed to send up to [x] characters per message");

INSERT INTO `{prefix}setting_group_subs` (`name`, `group_id`, `key`, `order`, `package`) VALUES
('AI Chatbot', 2, 'chatbot', (SELECT MAX(p.`order`) + 1 FROM `{prefix}setting_group_subs` as p), 'shaun_chatbot');

INSERT INTO `{prefix}settings` (`key`, `name`, `description`, `value`, `params`, `type`, `order`, `group_id`, `group_sub_id`, `hidden`) VALUES
('shaun_chatbot.enable', 'Enable', "If this option is disable, member can't access chatbot menu.", '0', '', 'checkbox', 1, 2, (SELECT `id` FROM `{prefix}setting_group_subs` WHERE `key` = 'chatbot'), 0);

INSERT INTO `{prefix}packages` (`name`, `version`, `created_at`, `updated_at`) VALUES
('shaun_chatbot', '1.0.0', NOW(), NOW());

INSERT INTO `{prefix}chatbot_providers` (`name`, `description`, `key`, `class`, `config`, `is_default`, `created_at`, `updated_at`) VALUES
('OpenAI GPT', 'OpenAI GPT is a powerful language model developed by OpenAI', 'openai', 'Packages\\ShaunSocial\\Chatbot\\Providers\\OpenAIProvider', '{"api_key":"","model":"gpt-4o-mini","temperature":0.7,"max_tokens":1000,"system_prompt":"You are a helpful AI assistant."}', 1, NOW(), NOW()),
('Claude AI', 'Claude is an advanced AI developed by Anthropic for helpful and honest interactions', 'claude', 'Packages\\ShaunSocial\\Chatbot\\Providers\\ClaudeProvider', '{"api_key":"","model":"claude-3-sonnet-20240229","temperature":0.7,"max_tokens":1000,"system_prompt":"You are a helpful AI assistant."}', 0, NOW(), NOW()),
('Google Gemini', "Gemini is Google's multimodal AI optimized for reasoning and code.", 'gemini', 'Packages\\ShaunSocial\\Chatbot\\Providers\\GeminiProvider', '{"api_key":"","model":"gemini-1.5-pro","temperature":0.7,"max_output_tokens":1000,"system_prompt":"You are a helpful AI assistant."}', 0, NOW(), NOW()),
('xAI Grok', 'Grok is an AI chatbot developed by xAI with a rebellious sense of humor.', 'grok', 'Packages\\ShaunSocial\\Chatbot\\Providers\\GrokProvider', '{"api_key":"","model":"grok-beta","temperature":0.7,"max_tokens":1000,"system_prompt":"You are a helpful AI assistant."}', 0, NOW(), NOW()),
('Perplexity AI', "Perplexity AI uses LLaMA-based models to answer with web-grounded responses.", 'perplexity', 'Packages\\ShaunSocial\\Chatbot\\Providers\\PerplexityProvider', '{"api_key":"","model":"llama-3.1-sonar-small-128k-online","temperature":0.7,"max_tokens":1000,"system_prompt":"You are a helpful AI assistant."}', 0, NOW(), NOW());

INSERT INTO `{prefix}model_maps` (`subject_type`, `model_class`) VALUES
('chatbot_providers', 'Packages\\ShaunSocial\\Chatbot\\Models\\ChatbotProvider');