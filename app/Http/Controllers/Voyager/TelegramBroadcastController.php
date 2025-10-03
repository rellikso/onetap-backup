<?php

namespace App\Http\Controllers\Voyager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use TCG\Voyager\Models\DataType;

class TelegramBroadcastController extends Controller
{
    public function handle(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('voyager.login');
        } elseif (!$request->user()->hasRole('admin')) {
            return redirect()->route('landing');
        }

        $users = User::whereNotNull('tg_id')->get();
        $dataType = DataType::where('slug', 'users')->first();

        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                '_token' => 'required',
                'users' => 'required|array',
                'users.*' => 'required|exists:users,tg_id',
                'markdown' => 'required|string',
            ]);

            if ($validator->fails()) {
                return redirect()
                    ->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            $selectedIds = $request->input('users', []);
            $markdown = $request->input('markdown');

            $recipients = $users->whereIn('tg_id', $selectedIds);

            foreach ($recipients as $user) {
                Http::post("https://api.telegram.org/bot" . env('TELEGRAM_AUTH_BOT_TOKEN') . "/sendMessage", [
                    'chat_id' => $user->tg_id,
                    'text' => $markdown,
                    'parse_mode' => 'Markdown',
                ]);
            }

            return redirect()
                ->back()
                ->withInput()
                ->with([
                    'message'    => 'Message sent to ' . $recipients->count() . ' users!',
                    'alert-type' => 'success',
                ]);
        }

        $oldUsers = old('users', []);

        if (empty($oldUsers)) {
            $oldUsers = $users->pluck('tg_id');
        } else {
            $oldUsers = collect($oldUsers);
        }

        $dataTypeContent['users'] = $oldUsers;
        $dataTypeContent['markdown'] = old('markdown') ?? '';

        return view('voyager::telegram-broadcast.telegram-broadcast')
            ->with([
                'users' => $users,
                'dataType' => $dataType,
                'dataTypeContent' => $dataTypeContent,
                'isModelTranslatable' => true,
                ]);
    }
}
