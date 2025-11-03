<?php

namespace App\Http\Controllers;

use BotMan\BotMan\BotMan;
use BotMan\BotMan\BotManFactory;
use BotMan\BotMan\Drivers\DriverManager;
use BotMan\Drivers\Web\WebDriver;
use BotMan\BotMan\Cache\LaravelCache;
use Illuminate\Support\Facades\Auth;
use App\BotMan\Conversations\AskNameConversation;
use Illuminate\Support\Facades\Session;


class BotManController extends Controller
{
    public function handle()
    {
        // Load the WebDriver
        DriverManager::loadDriver(WebDriver::class);

        // Create BotMan instance
        $botman = BotManFactory::create([
            'conversation_cache_time' => 30,
        ], new LaravelCache());

        // Respond to "my name"
        $botman->hears('my name', function ($bot) {
            $bot->startConversation(new AskNameConversation);
        });

        // Respond to "who am i"
        $botman->hears('who am i', function ($bot) {
            if (Auth::check()) {
                $user = Auth::user();
                $bot->reply("You're logged in as {$user->name}.");
            } else {
                $bot->reply("You're not logged in yet. Try logging in first.");
            }
        });

        // Fallback for unknown messages
        $botman->fallback(function (BotMan $bot) {
            $bot->reply("Sorry, I didn't understand that. Try saying 'my name' or 'who am i' 'form submitted'.");
        });


            $botman->hears('Hi', function ($bot) {
        if (Session::has('botman_trigger')) {
            $bot->reply('Would you like to view your submitted form?');
            Session::forget('botman_trigger');
        } else {
            $bot->reply('Hi there! How can I help you today?');
        }
    });

        // Listen for incoming messages
        $botman->listen();
    }
}