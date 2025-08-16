{{-- resources/views/projects/show.blade.php --}}
@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row g-4">
            {{-- Sidebar المشاريع --}}
            <div class="col-md-3">
                <div class="soft-card p-3 sidebar">
                    <h6 class="mb-2 text-muted">المشاريع</h6>
                    <div class="list-group">
                        {{-- resources/views/projects/show.blade.php --}}
                        @foreach ($projects as $p)
                            <a href="{{ route('projects.show', $p) }}"
                                class="list-group-item list-group-item-action {{ $p->id === $project->id ? 'active' : '' }}">
                                <span class="proj-dot" style="background: {{ $p->color }}"></span>
                                {{ $p->name }}
                            </a>
                        @endforeach

                    </div>
                    <hr>
                    <form class="mt-2" method="POST" action="{{ route('tasks.store', $project) }}">
                        @csrf
                        <label class="form-label">مهمة جديدة</label>
                        <input name="title" class="form-control mb-2" placeholder="اسم المهمة" required>
                        <select name="stage" class="form-select mb-2">
                            <option value="todo">المطلوب</option>
                            <option value="in_progress">جاري التنفيذ</option>
                        </select>
                        <button class="btn btn-outline-primary w-100">إضافة</button>
                    </form>
                </div>
            </div>

            {{-- Kanban --}}
            <div class="col-md-9">
                <div class="soft-card p-3">
                    {{-- resources/views/projects/show.blade.php داخل الهيدر --}}
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="proj-dot" style="background: {{ $project->color }}"></span>
                            <h4 class="mb-0">{{ $project->name }}</h4>
                        </div>
                        <span class="badge badge-prio {{ $project->priority }}">{{ strtoupper($project->priority) }}</span>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <h6 class="mb-2">المطلوب</h6>
                            <div id="col-todo" class="kanban-col">
                                @foreach ($todo as $t)
                                    <div class="task-item d-flex justify-content-between align-items-center"
                                        data-id="{{ $t->id }}">
                                        <span class="title">{{ $t->title }}</span>
                                        <button type="button" class="btn btn-sm px-2 btn-outline-danger p-0 ms-2 btn-delete"
                                            title="حذف">✕</button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-4">
                            <h6 class="mb-2">جاري التنفيذ</h6>
                            <div id="col-inprogress" class="kanban-col">
                                @foreach ($inProgress as $t)
                                    <div class="task-item" data-id="{{ $t->id }}">{{ $t->title }}</div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-4">
                            <h6 class="mb-2">تم التنفيذ</h6>
                            <div id="col-done" class="kanban-col">
                                @foreach ($done as $t)
                                    <div class="task-item" data-id="{{ $t->id }}">{{ $t->title }}</div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.2/dist/confetti.browser.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4/animate.min.css">

    <style>
        /* احترام تقليل الحركة */
        @media (prefers-reduced-motion: reduce) {
            .animate__animated {
                animation: none !important;
            }
        }

        .emoji {
            position: fixed;
            top: -40px;
            font-size: 28px;
            pointer-events: none;
            z-index: 9999;
            animation: fall 2.4s linear forwards;
        }

        @keyframes fall {
            to {
                transform: translateY(110vh) rotate(360deg);
                opacity: .95;
            }
        }

        .balloon {
            position: fixed;
            bottom: -60px;
            font-size: 36px;
            pointer-events: none;
            z-index: 9998;
            animation: rise 3.2s ease-out forwards;
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, .2));
        }

        @keyframes rise {
            to {
                transform: translateY(-110vh);
                opacity: .9;
            }
        }
    </style>

    {{-- JS للسحب والإفلات + حفظ الترتيب --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // ===== الصوت (براافو عليك) =====
            // غيّر المسار لو غيرت اسم الملف
            const bravo = new Audio("{{ asset('audio/bravo-medhat.mp3') }}");
            bravo.preload = 'auto';
            bravo.volume = 0.9; // عدّلها حسب رغبتك

            const saveOrder = (stage, container) => {
                const ids = Array.from(container.querySelectorAll('.task-item')).map(e => e.dataset.id);
                fetch("{{ route('tasks.reorder', $project) }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        stage: stage,
                        task_ids: ids
                    })
                }).catch(() => alert('حدث خطأ أثناء الحفظ'));
            };

            const todo = document.getElementById('col-todo');
            const inProg = document.getElementById('col-inprogress');
            const done = document.getElementById('col-done');

            // ========== مؤثرات احتفال إضافية ==========
            let celebrating = false; // تجنّب تكرار الاحتفال لو النقل سريع جدًا

            function confettiArcs() {
                if (!window.confetti) return;
                const end = Date.now() + 1500;
                (function frame() {
                    confetti({
                        particleCount: 80,
                        startVelocity: 55,
                        spread: 65,
                        origin: {
                            y: 0.2
                        }
                    });
                    if (Date.now() < end) requestAnimationFrame(frame);
                })();
                confetti({
                    particleCount: 120,
                    angle: 60,
                    origin: {
                        x: 0
                    }
                });
                confetti({
                    particleCount: 120,
                    angle: 120,
                    origin: {
                        x: 1
                    }
                });
            }

            function fireworks(duration = 1800) {
                if (!window.confetti) return;
                const end = Date.now() + duration;
                (function frame() {
                    confetti({
                        particleCount: 14,
                        angle: Math.random() * 360,
                        spread: 60,
                        startVelocity: 50,
                        origin: {
                            x: Math.random(),
                            y: Math.random() / 2
                        },
                        scalar: 1
                    });
                    if (Date.now() < end) requestAnimationFrame(frame);
                })();
            }

            function emojiRain() {
                const emojis = ['🎉', '✨', '🥳', '🎊', '⭐', '🔥', '🐥', '👏'];
                for (let i = 0; i < 26; i++) {
                    const span = document.createElement('span');
                    span.className = 'emoji';
                    span.textContent = emojis[Math.floor(Math.random() * emojis.length)];
                    span.style.left = Math.random() * 100 + 'vw';
                    span.style.animationDelay = (Math.random() * 0.9) + 's';
                    document.body.appendChild(span);
                    setTimeout(() => span.remove(), 2800);
                }
            }

            function balloonRise() {
                const balloons = ['🎈', '🎈', '🎈', '🎈', '🎈', '🎈', '🎈', '🎈', '🎈', '🎈'];
                for (let i = 0; i < balloons.length; i++) {
                    const b = document.createElement('span');
                    b.className = 'balloon';
                    b.textContent = balloons[i];
                    b.style.left = (Math.random() * 100) + 'vw';
                    b.style.animationDelay = (Math.random() * 0.8) + 's';
                    document.body.appendChild(b);
                    setTimeout(() => b.remove(), 3400);
                }
            }

            function swirlAroundElement(el) {
                if (!window.confetti || !el) return;
                const rect = el.getBoundingClientRect();
                const origin = {
                    x: (rect.left + rect.width / 2) / window.innerWidth,
                    y: (rect.top + rect.height / 2) / window.innerHeight
                };
                confetti({
                    particleCount: 50,
                    spread: 70,
                    startVelocity: 45,
                    scalar: 1.1,
                    origin
                });
            }

            function celebrate(taskEl) {
                if (celebrating) return;
                celebrating = true;

                const title = (taskEl?.textContent || 'مهمة').trim();

                // SweetAlert2 مع أنيميشن
                Swal.fire({
                    title: '🎉 تم التنفيذ!',
                    html: `<b>${title}</b><br>يوغتي كوتي أشطر كتكوت 🐥`,
                    icon: 'success',
                    confirmButtonText: 'تمام',
                    timer: 4600,
                    timerProgressBar: true,
                    showClass: {
                        popup: 'animate__animated animate__rubberBand'
                    },
                    hideClass: {
                        popup: 'animate__animated animate__fadeOutUp'
                    },
                    willOpen: () => {
                        // شغّل الصوت
                        try {
                            bravo.currentTime = 0;
                            bravo.play().catch(() => {});
                        } catch (_) {}
                        // أول دفعة مؤثرات
                        swirlAroundElement(taskEl);
                        confettiArcs();
                        emojiRain();
                        balloonRise();
                        fireworks(1000);
                    }
                }).then(() => {
                    celebrating = false;
                });
            }
            // ========== نهاية المؤثرات ==========

            const common = {
                group: 'kanban',
                animation: 150,
                onEnd: function(evt) {
                    const toStage = evt.to.id === 'col-todo' ? 'todo' : evt.to.id === 'col-inprogress' ?
                        'in_progress' : 'done';
                    const fromStage = evt.from.id === 'col-todo' ? 'todo' : evt.from.id ===
                        'col-inprogress' ? 'in_progress' : 'done';

                    saveOrder(toStage, evt.to);
                    if (evt.from !== evt.to) saveOrder(fromStage, evt.from);

                    if (toStage === 'done' && fromStage !== 'done') {
                        celebrate(evt.item);
                    }
                }
            };

            new Sortable(todo, common);
            new Sortable(inProg, common);
            new Sortable(done, common);
        });
    </script>
@endsection
