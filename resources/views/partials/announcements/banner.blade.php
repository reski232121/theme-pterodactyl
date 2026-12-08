@php
    try {
        $announcements = \Pterodactyl\Models\Announcement::query()->visibleFor(auth()->user())->get();
    } catch (\Throwable) {
        $announcements = collect();
    }
@endphp

@if($announcements->isNotEmpty())
    <style>
        .zerosix-announcement {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin: 0 auto;
            padding: 0.75rem 1rem;
            max-width: 1200px;
            border-radius: 0.5rem;
            border: 1px solid rgba(148, 163, 184, 0.25);
            background: rgba(21, 26, 32, 0.95);
            color: #e8f0f5;
            font-family: "IBM Plex Sans", "Roboto", system-ui, sans-serif;
            font-size: 0.875rem;
            line-height: 1.5;
        }

        .zerosix-announcement + .zerosix-announcement {
            margin-top: 0.5rem;
        }

        .zerosix-announcement[data-level="success"] { border-color: rgba(34, 197, 94, 0.5); }
        .zerosix-announcement[data-level="warning"] { border-color: rgba(234, 179, 8, 0.5); }
        .zerosix-announcement[data-level="danger"] { border-color: rgba(239, 68, 68, 0.55); }

        .zerosix-announcement .title {
            display: block;
            font-weight: 600;
            margin-bottom: 0.15rem;
        }

        .zerosix-announcement .dismiss {
            margin-left: auto;
            border: 0;
            background: transparent;
            color: inherit;
            opacity: 0.7;
            font-size: 1.1rem;
            line-height: 1;
            cursor: pointer;
            padding: 0 0.25rem;
        }

        .zerosix-announcement .dismiss:hover {
            opacity: 1;
        }

        .zerosix-announcements-wrapper {
            padding: 1rem 1rem 0;
        }
    </style>

    <div class="zerosix-announcements-wrapper">
        @foreach($announcements as $announcement)
            <div class="zerosix-announcement" data-level="{{ $announcement->level }}" data-zerosix-announcement="{{ $announcement->id }}">
                <div>
                    <span class="title">{{ $announcement->title }}</span>
                    {{ $announcement->body }}
                </div>
                <button type="button" class="dismiss" aria-label="Dismiss announcement">&times;</button>
            </div>
        @endforeach
    </div>

    <script>
        (function () {
            var key = 'zerosix:announcements:dismissed';
            var dismissed = [];

            try {
                dismissed = JSON.parse(window.localStorage.getItem(key) || '[]');
            } catch (error) {
                dismissed = [];
            }

            if (!Array.isArray(dismissed)) {
                dismissed = [];
            }

            var token = document.querySelector('meta[name="csrf-token"]');
            var authenticated = !!(window.PterodactylUser && window.PterodactylUser.uuid);

            document.querySelectorAll('[data-zerosix-announcement]').forEach(function (node) {
                var id = node.getAttribute('data-zerosix-announcement');

                if (dismissed.indexOf(id) !== -1) {
                    node.remove();
                    return;
                }

                var button = node.querySelector('.dismiss');
                if (!button) return;

                button.addEventListener('click', function () {
                    node.remove();
                    dismissed.push(id);

                    try {
                        window.localStorage.setItem(key, JSON.stringify(dismissed));
                    } catch (error) {
                        // Storage may be unavailable; the server still records it.
                    }

                    if (authenticated && token) {
                        fetch('/announcements/' + id + '/dismiss', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': token.getAttribute('content'),
                                'Accept': 'application/json',
                            },
                            credentials: 'same-origin',
                        }).catch(function () {
                            // A guest or offline tab keeps the local dismissal only.
                        });
                    }
                });
            });
        })();
    </script>
@endif
