{{-- <x-filament-widgets::widget>
    <x-filament::section>
        <h2 class="text-xl font-bold mb-4">
            টাস্ক Gantt Chart
        </h2>

        <div
            id="gantt"
            wire:ignore
            data-tasks='@json($tasks)'
            style="height:600px; overflow:auto;"
        >
        </div>
    </x-filament::section>
    @once
        @push('scripts')
            <script>
                console.log(window.Gantt);
                document.addEventListener('livewire:navigated', initGantt);
                document.addEventListener('DOMContentLoaded', initGantt);

                function initGantt() {

                    const element = document.getElementById('gantt');

                    if (! element) {
                        return;
                    }

                    const tasks = JSON.parse(element.dataset.tasks);

                    element.innerHTML = '';

                    new Gantt('#gantt', tasks, {

                        view_mode: 'Month',

                        language: 'en',

                        today_button: true,

                        popup: ({ task }) => {

                            return `
                                <div style="padding:12px;min-width:250px">

                                    <h3 style="font-weight:bold">
                                        ${task.name}
                                    </h3>

                                    <hr>

                                    <p><b>শুরু:</b> ${task.start}</p>

                                    <p><b>শেষ:</b> ${task.end}</p>

                                    <p><b>অগ্রগতি:</b> ${task.progress}%</p>

                                    <p><b>দায়িত্বপ্রাপ্ত:</b> ${task.assigned_to ?? ''}</p>

                                    <p><b>অবস্থা:</b> ${task.status}</p>

                                </div>
                            `;
                        },

                        on_click(task) {

                            window.location.href =
                                '/admin/tasks/' + task.id + '/edit';

                        },

                    });

                }
                
            </script>
        @endpush
    @endonce
</x-filament-widgets::widget> --}}
<x-filament-widgets::widget>

    @once
        @push('styles')
            <link rel="stylesheet"
                  href="https://cdn.jsdelivr.net/npm/frappe-gantt/dist/frappe-gantt.css">
            <style>
                .gantt-completed {
                    background-color: #22c55e !important;
                }
                .gantt-progress {
                    background-color: #3b82f6 !important;
                }
                .gantt-pending {
                    background-color: #f59e0b !important;
                }
                .gantt-stopped {
                    background-color: #ef4444 !important;
                }
                
                .gantt-btn {
                    display: inline-block;
                    padding: 6px 12px;
                    background-color: #2563EB; /* blue-600 */
                    color: #ffffff;
                    text-decoration: none;
                    border-radius: 6px;
                    font-size: 14px;
                    font-weight: 500;
                    transition: background-color 0.2s ease;
                    cursor: pointer;
                }

                .gantt-btn:hover {
                    background-color: #1d4ed8; /* blue-700 */
                }

                .gantt-btn:active {
                    background-color: #1e40af; /* blue-800 */
                }
            </style>
        @endpush

        @push('scripts')
            <script src="https://cdn.jsdelivr.net/npm/frappe-gantt/dist/frappe-gantt.umd.js"></script>
        @endpush
    @endonce

    <x-filament::section>
        <h2 class="text-xl font-bold mb-4">
            টাস্ক গান্ট চার্ট
        </h2>

        <div
            id="gantt"
            wire:ignore
            data-tasks='@json($tasks)'
            style="height:600px; overflow:auto;"
        ></div>
    </x-filament::section>

    @push('scripts')
        <script>
            document.addEventListener('livewire:navigated', initGantt);
            document.addEventListener('DOMContentLoaded', initGantt);

            function initGantt() {

                console.log(window.Gantt);

                const element = document.getElementById('gantt');

                if (!element || typeof Gantt === 'undefined') {
                    return;
                }

                const tasks = JSON.parse(element.dataset.tasks);

                element.innerHTML = '';

                new Gantt('#gantt', tasks, {
                    view_mode: 'Month',
                    popup: ({ task }) => {

                        return `
                            <div style="padding:12px;min-width:250px">

                                <h3 style="font-weight:bold">
                                    ${task.name}
                                </h3>

                                <hr>

                                <p><b>শুরু:</b> ${task.start}</p>

                                <p><b>শেষ:</b> ${task.end}</p>

                                <p><b>অগ্রগতি:</b> ${task.progress}%</p>

                                <p><b>দায়িত্বপ্রাপ্ত:</b> ${task.assigned_to ?? ''}</p>

                                <p><b>অবস্থা:</b> ${task.status}</p>
                                <a href="/admin/tasks/${task.id}/edit"
                                    class="gantt-btn">
                                    টাস্ক সম্পাদনা করুন
                                </a>

                            </div>
                        `;
                    },
                    // on_click: (task) => {
                    //     window.location.href = `/admin/tasks/${task.id}/edit`;
                    // },
                });
            }
        </script>
    @endpush

</x-filament-widgets::widget>
