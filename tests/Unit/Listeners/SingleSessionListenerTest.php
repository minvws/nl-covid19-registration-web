<?php

declare(strict_types=1);

namespace Tests\Unit\Listeners;

use App\Listeners\SingleSession;
use App\Models\User;
use Illuminate\Auth\Events\Login;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Tests\TestCase;

class SingleSessionListenerTest extends TestCase
{
    use RefreshDatabase;

    public function testRemoveSessionsWhenAdmin(): void
    {
        $user = new User();
        $user->id = 1234;
        $user->is_admin = true;
        Auth::setUser($user);

        $event = new Login('web', $user, false);

        $this->setSession('sess-1111');

        $this->setupDb();

        // Don't remove single session
        $listener = new SingleSession(false);
        $listener->handle($event);

        $result = DB::table(config('session.table', 'sessions'))->count();
        $this->assertEquals(2, $result);
    }

    public function testDontRemoveSessionsWhenAdmin(): void
    {
        $user = new User();
        $user->id = 1234;
        $user->is_admin = true;
        Auth::setUser($user);

        $event = new Login('web', $user, false);

        $this->setSession('sess-1111');

        $this->setupDb();

        // Don't remove single session
        $listener = new SingleSession(true);
        $listener->handle($event);

        $result = DB::table(config('session.table', 'sessions'))->count();
        $this->assertEquals(4, $result);
    }

    public function testRemoveMultiSession(): void
    {
        $user = new User();
        $user->id = 1234;
        Auth::setUser($user);

        $event = new Login('web', $user, false);

        $this->setSession('sess-1111');

        $this->setupDb();

        // Remove multiple sessions
        $listener = new SingleSession(true);
        $listener->handle($event);

        $result = DB::table(config('session.table', 'sessions'))->count();
        $this->assertEquals(2, $result);
    }

    public function testDontRemoveWhenNotLoggedIn(): void
    {
        $user = new User();
        $user->id = 1234;
        $event = new Login('web', $user, false);
        // Dont do auth::setUser

        $this->setupDb();

        // Remove multiple sessions
        $listener = new SingleSession(true);
        $listener->handle($event);

        $result = DB::table(config('session.table', 'sessions'))->count();
        $this->assertEquals(4, $result);
    }

    protected function setupDb()
    {
        app('config')->set('session.driver', 'database');

        DB::table(config('session.table', 'sessions'))->truncate();

        DB::table(config('session.table', 'sessions'))
            ->insert(['user_id' => 1234, 'id' => 'sess-1111', 'payload' => 'foo', 'last_activity' => 4]);
        DB::table(config('session.table', 'sessions'))
            ->insert(['user_id' => 1234, 'id' => 'sess-2222', 'payload' => 'foo', 'last_activity' => 4]);
        DB::table(config('session.table', 'sessions'))
            ->insert(['user_id' => 1234, 'id' => 'sess-3333', 'payload' => 'foo', 'last_activity' => 4]);
        DB::table(config('session.table', 'sessions'))
            ->insert(['user_id' => 5678, 'id' => 'sess-4444', 'payload' => 'foo', 'last_activity' => 4]);

        $result = DB::table(config('session.table', 'sessions'))->count();
        $this->assertEquals(4, $result);
    }

    protected function setSession(string $sessionId)
    {
        $session = new Session(new MockArraySessionStorage());
        $session->setId($sessionId);

        $request = request();
        $request->setSession($session);
    }
}
