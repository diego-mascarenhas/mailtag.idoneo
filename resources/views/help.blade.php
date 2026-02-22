<x-guest-layout>
    <div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl">
            <div class="mb-8 flex items-center justify-between">
                <h1 class="text-3xl font-semibold text-gray-900 dark:text-white">Help</h1>
                @auth
                    <a href="{{ url('/admin') }}" class="text-sm font-medium text-amber-600 hover:text-amber-500 dark:text-amber-400">
                        ← Back to panel
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-amber-600 hover:text-amber-500 dark:text-amber-400">
                        Log in
                    </a>
                @endauth
            </div>

            <div class="prose prose-gray dark:prose-invert max-w-none">
                <h2>About Idoneo Mailtag</h2>
                <p>
                    <strong>Mailtag</strong> is an application to manage multiple email mailboxes and classify messages using AI.
                    It is part of the <strong>Idoneo</strong> suite and is designed for use by teams.
                </p>

                <h3>What it does</h3>
                <ul>
                    <li><strong>Mailboxes:</strong> Configure several IMAP/POP3 mailboxes per team (host, port, encryption, credentials). Each team only sees its own mailboxes and emails.</li>
                    <li><strong>Sync:</strong> Emails are synced from your mailboxes into the app. You can trigger a sync manually from the Mailboxes list (“Sync now”) or from the Emails list (“Sync all mailboxes”). A scheduled task also runs sync every five minutes for all mailboxes.</li>
                    <li><strong>Classification:</strong> New emails are automatically classified by AI (e.g. support, sales, newsletter) using the <a href="https://laravel.com/ai" target="_blank" rel="noopener">Laravel AI SDK</a>. Classifications appear as tags on emails and can be used as filters. You can define and manage classification categories per team.</li>
                </ul>

                <h3>How to use it</h3>
                <ol>
                    <li>Log in and select or create a <strong>team</strong>.</li>
                    <li>In <strong>Mailboxes</strong>, add your mailboxes (host, port, encryption, username, password, protocol, folder). Use “Test connection” to verify before saving.</li>
                    <li>Run a sync (per mailbox or “Sync all mailboxes” from the Emails section). Emails will appear under <strong>Emails</strong> and will be queued for AI classification if a queue worker is running.</li>
                    <li>Optionally manage <strong>Classifications</strong> (categories) for your team. The AI will map to these or create new ones by slug.</li>
                </ol>

                <h3>Technical stack</h3>
                <p>
                    Built with Laravel 12, Jetstream (Livewire 4 + teams), Filament 5 as the only UI, Webklex/laravel-imap for IMAP, and the Laravel AI SDK for classification. Multi-tenancy is by team; all data is scoped per team.
                </p>

                <p class="mt-8 text-sm text-gray-500 dark:text-gray-400">
                    Idoneo Mailtag · <a href="{{ url('/admin') }}" class="underline">Open panel</a>
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>
