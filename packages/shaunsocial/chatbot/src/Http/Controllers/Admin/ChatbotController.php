<?php

namespace Packages\ShaunSocial\Chatbot\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;
use Packages\ShaunSocial\Chatbot\Models\ChatbotProvider;

class ChatbotController extends Controller
{
    public function __construct()
    {
       $this->middleware('has.permission:admin.chatbot.manage');
    }

    public function index(Request $request)
    {
        $breadcrumbs = [
            [
                'title' => __('Dashboard'),
                'route' => 'admin.dashboard.index',
            ],
            [
                'title' => __('Chatbots'),
            ],
        ];
        $title = __('Chatbots');
        $chatbots = ChatbotProvider::all();

        return view('shaun_chatbot::admin.chatbot.index', compact('breadcrumbs', 'title', 'chatbots'));
    }


    public function edit($id)
    {
        $chatbot = ChatbotProvider::findOrFail($id);

        $title = __('Edit Chatbot Provider');

        return view('shaun_chatbot::admin.chatbot.edit', compact('title', 'chatbot'));
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|max:255',
        ];

        $id = $request->id;
        $chatbot = ChatbotProvider::findOrFail($id);

        $validation = Validator::make(
            $request->all(),
            $rules,
            [
                'name.required' => __('The name is required.'),
                'name.max' => __('The name must not be greater than 255 characters.')
            ]
        );

        if ($validation->fails()) {
            return response()->json([
                'status' => false,
                'messages' => $validation->getMessageBag()->all(),
            ]);
        }

        $class = $chatbot->getClass();
        $result = $class->checkConfig($request->post('config', []));
        if (! $result['status']) {
            return response()->json([
                'status' => false,
                'messages' => [
                    $result['message']
                ],
            ]);
        }

        $request->mergeIfMissing([
            'is_default' => false,
        ]);

        $data = $request->except('id', '_token', 'config');

        // Cast config values to proper types
        $config = $request->post('config', []);
        if (isset($config['temperature'])) {
            $config['temperature'] = (float) $config['temperature'];
        }
        if (isset($config['max_tokens'])) {
            $config['max_tokens'] = (int) $config['max_tokens'];
        }
        if (isset($config['max_output_tokens'])) {
            $config['max_output_tokens'] = (int) $config['max_output_tokens'];
        }

        $data['config'] = json_encode($config);

        if ($chatbot->is_default) {
            $data['is_default'] = true;
        }

        if (! $chatbot->is_default && $data['is_default']) {
            ChatbotProvider::query()->update(['is_default' => 0]);
        }

        $chatbot->update($data);
        $request->session()->flash('admin_message_success', __('Chatbot has been successfully updated.'));

        return response()->json([
            'status' => true,
        ]);
    }
}
