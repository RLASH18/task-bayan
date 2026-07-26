<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.public-head', ['title' => 'Browse Tasks'])
</head>

<body
    class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-50 antialiased selection:bg-primary-500 selection:text-white pt-20">

    {{-- Navigation --}}
    <x-public-nav />

    {{-- Search Header --}}
    <div class="bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 py-8 mt-4">
        <div class="max-w-7xl mx-auto px-6">
            <h1 class="text-4xl font-extrabold text-slate-900 dark:text-white mb-6">Find your next task</h1>
            <form id="searchForm" action="{{ route('tasks.index') }}" method="GET"
                class="flex flex-col md:flex-row items-center gap-2 bg-slate-50 dark:bg-slate-950 p-2 rounded-2xl border border-slate-200 dark:border-slate-800">

                {{-- Job Title / Keywords Input --}}
                <div
                    class="flex-1 flex items-center bg-white dark:bg-slate-900 px-4 py-3 rounded-xl w-full focus-within:ring-2 focus-within:ring-primary-500 transition-shadow relative">
                    <svg class="w-5 h-5 text-slate-400 mr-3 shrink-0" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" name="search" id="searchInput" value="{{ request('search') }}"
                        placeholder="Job title, keywords, or description"
                        class="w-full bg-transparent border-0 focus:ring-0 text-slate-900 dark:text-white p-0 outline-none placeholder:text-slate-400 pr-7">
                    <button type="button" id="clearSearchBtn" onclick="clearSearchInput()"
                        class="{{ request()->filled('search') ? '' : 'hidden' }} absolute right-3 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
                        aria-label="Clear search">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="hidden md:block w-px h-8 bg-slate-200 dark:bg-slate-800"></div>

                {{-- Location Input --}}
                <div
                    class="flex-1 flex items-center bg-white dark:bg-slate-900 px-4 py-3 rounded-xl w-full focus-within:ring-2 focus-within:ring-primary-500 transition-shadow relative">
                    <svg class="w-5 h-5 text-slate-400 mr-3 shrink-0" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <input type="text" name="location" id="locationInput" value="{{ request('location') }}"
                        placeholder="City, state, or 'Remote'"
                        class="w-full bg-transparent border-0 focus:ring-0 text-slate-900 dark:text-white p-0 outline-none placeholder:text-slate-400 pr-7">
                    <button type="button" id="clearLocationBtn" onclick="clearLocationInput()"
                        class="{{ request()->filled('location') ? '' : 'hidden' }} absolute right-3 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
                        aria-label="Clear location">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <button type="submit"
                    class="w-full md:w-auto bg-primary-600 text-white font-bold px-8 py-3.5 rounded-xl hover:bg-primary-700 transition-colors">Find
                    Tasks</button>
            </form>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="max-w-7xl mx-auto px-6 py-8">
        <div class="grid lg:grid-cols-4 gap-8">
            {{-- Redesigned Sidebar Filters --}}
            <div class="lg:col-span-1">
                <div
                    class="sticky top-28 bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-3xl p-6 shadow-sm">
                    <form id="filterForm" action="{{ route('tasks.index') }}" method="GET">
                        @php
                            $activeCount = 0;
                            if (request()->filled('search')) {
                                $activeCount++;
                            }
                            if (request()->filled('location')) {
                                $activeCount++;
                            }
                            if (request()->filled('category')) {
                                $activeCount += count((array) request('category'));
                            }
                            if (request()->filled('min_budget') && request('min_budget') > 0) {
                                $activeCount++;
                            }
                        @endphp

                        <div
                            class="flex items-center justify-between pb-4 mb-5 border-b border-slate-100 dark:border-slate-800">
                            <div class="flex items-center gap-2">
                                <h3 class="text-base font-bold text-slate-900 dark:text-white">Filters</h3>
                                <span id="activeCountBadge"
                                    class="{{ $activeCount > 0 ? '' : 'hidden' }} bg-emerald-100 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-300 text-xs font-extrabold px-2 py-0.5 rounded-full">
                                    {{ $activeCount }}
                                </span>
                            </div>
                            @if (request()->hasAny(['search', 'location', 'category', 'min_budget']))
                                <a href="{{ route('tasks.index') }}" onclick="resetFilters(event)"
                                    class="text-xs text-emerald-600 dark:text-emerald-400 hover:text-emerald-700 font-bold flex items-center gap-1 transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                    </svg>
                                    Reset
                                </a>
                            @endif
                        </div>

                        <div class="space-y-6">
                            <!-- Category Filter -->
                            <div>
                                <h4
                                    class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-3">
                                    Categories</h4>
                                <div class="space-y-1.5 max-h-64 overflow-y-auto pr-1">
                                    @foreach ($categories as $cat)
                                        @php
                                            $selectedCats = (array) request('category');
                                            $isChecked =
                                                in_array($cat->slug, $selectedCats) ||
                                                request('category') === $cat->slug;
                                        @endphp
                                        <label
                                            class="flex items-center justify-between p-2 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800/60 cursor-pointer transition-all group {{ $isChecked ? 'bg-emerald-50/60 dark:bg-emerald-950/30' : '' }}">
                                            <div class="flex items-center gap-3">
                                                <input type="checkbox" name="category[]" value="{{ $cat->slug }}"
                                                    {{ $isChecked ? 'checked' : '' }}
                                                    class="accent-emerald-600 dark:accent-emerald-500 text-emerald-600 focus:ring-emerald-500 w-4 h-4 rounded border-slate-300 dark:border-slate-700 transition-colors cursor-pointer">
                                                <span
                                                    class="text-sm font-medium text-slate-700 dark:text-slate-300 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">
                                                    {{ $cat->name }}
                                                </span>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Budget Range Filter -->
                            <div class="pt-4 border-t border-slate-100 dark:border-slate-800">
                                @php
                                    $currentMin = (int) request('min_budget', 0);
                                @endphp
                                <div class="flex items-center justify-between mb-2">
                                    <h4
                                        class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">
                                        Minimum Budget</h4>
                                    <span id="budgetValueDisplay"
                                        class="text-xs font-extrabold text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/80 px-2.5 py-0.5 rounded-full border border-emerald-200/60 dark:border-emerald-800/60">
                                        {{ $currentMin == 0 ? 'Any' : '₱' . number_format($currentMin) . '+' }}
                                    </span>
                                </div>
                                <input type="range" name="min_budget" min="0" max="50000"
                                    step="500" value="{{ $currentMin }}"
                                    oninput="document.getElementById('budgetValueDisplay').innerText = this.value == 0 ? 'Any' : '₱' + Number(this.value).toLocaleString() + '+'"
                                    class="w-full h-2 bg-slate-200 dark:bg-slate-800 rounded-lg appearance-none cursor-pointer accent-emerald-600 dark:accent-emerald-500">
                                <div class="flex justify-between text-[10px] font-semibold text-slate-400 mt-1.5">
                                    <span>Any</span>
                                    <span>₱50,000+</span>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Task List --}}
            <div class="lg:col-span-3">
                <div class="flex items-center justify-between mb-4">
                    <p class="text-slate-600 dark:text-slate-400 text-sm font-medium">
                        Showing <span id="totalTasksCount"
                            class="font-bold text-slate-900 dark:text-white">{{ $tasks->total() }}</span>
                        {{ Str::plural('job', $tasks->total()) }}
                    </p>
                </div>

                {{-- Dynamic Tasks Container --}}
                <div id="tasksContainer" class="transition-opacity duration-200">
                    @include('pages.tasks.partials.task-list', ['tasks' => $tasks])
                </div>
            </div>
        </div>
    </div>

    {{-- AJAX Fetch Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchForm = document.getElementById('searchForm');
            const filterForm = document.getElementById('filterForm');
            const tasksContainer = document.getElementById('tasksContainer');
            const totalTasksCount = document.getElementById('totalTasksCount');
            const searchInput = document.getElementById('searchInput');
            const locationInput = document.getElementById('locationInput');
            const clearSearchBtn = document.getElementById('clearSearchBtn');
            const clearLocationBtn = document.getElementById('clearLocationBtn');

            function toggleClearBtn(input, btn) {
                if (input && btn) {
                    btn.classList.toggle('hidden', input.value.trim() === '');
                }
            }

            if (searchInput && clearSearchBtn) {
                searchInput.addEventListener('input', () => toggleClearBtn(searchInput, clearSearchBtn));
            }
            if (locationInput && clearLocationBtn) {
                locationInput.addEventListener('input', () => toggleClearBtn(locationInput, clearLocationBtn));
            }

            window.clearSearchInput = function() {
                if (searchInput) {
                    searchInput.value = '';
                    toggleClearBtn(searchInput, clearSearchBtn);
                    searchInput.focus();
                    fetchTasks();
                }
            };

            window.clearLocationInput = function() {
                if (locationInput) {
                    locationInput.value = '';
                    toggleClearBtn(locationInput, clearLocationBtn);
                    locationInput.focus();
                    fetchTasks();
                }
            };

            function fetchTasks(url = null) {
                let fetchUrl = '';

                if (url) {
                    fetchUrl = url;
                } else {
                    const params = new URLSearchParams();

                    // Read current search & location inputs
                    if (searchForm) {
                        const searchVal = searchInput ? searchInput.value.trim() : '';
                        const locationVal = locationInput ? locationInput.value.trim() : '';
                        if (searchVal !== '') {
                            params.set('search', searchVal);
                        }
                        if (locationVal !== '') {
                            params.set('location', locationVal);
                        }
                    }

                    // Read current filter options
                    if (filterForm) {
                        const categories = Array.from(filterForm.querySelectorAll(
                                'input[name="category[]"]:checked'))
                            .map(cb => cb.value);
                        categories.forEach(cat => params.append('category[]', cat));

                        const minBudget = filterForm.querySelector('input[name="min_budget"]');
                        if (minBudget && Number(minBudget.value) > 0) {
                            params.set('min_budget', minBudget.value);
                        }
                    }

                    const queryString = params.toString();
                    fetchUrl = queryString ? `${window.location.pathname}?${queryString}` : window.location
                        .pathname;
                }

                tasksContainer.style.opacity = '0.5';

                fetch(fetchUrl, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        tasksContainer.innerHTML = data.html;
                        tasksContainer.style.opacity = '1';

                        if (totalTasksCount && data.total !== undefined) {
                            totalTasksCount.innerText = data.total;
                        }

                        updateActiveBadge();

                        window.history.pushState({}, '', fetchUrl);
                    })
                    .catch(err => {
                        tasksContainer.style.opacity = '1';
                        console.error('Error fetching tasks via AJAX:', err);
                    });
            }

            function updateActiveBadge() {
                const searchVal = searchInput?.value.trim();
                const locationVal = locationInput?.value.trim();
                const selectedCats = filterForm ? filterForm.querySelectorAll('input[name="category[]"]:checked')
                    .length : 0;
                const minBudgetVal = filterForm?.querySelector('input[name="min_budget"]')?.value;

                let count = 0;
                if (searchVal) count++;
                if (locationVal) count++;
                count += selectedCats;
                if (minBudgetVal && Number(minBudgetVal) > 0) count++;

                const activeCountBadge = document.getElementById('activeCountBadge');
                if (activeCountBadge) {
                    if (count > 0) {
                        activeCountBadge.innerText = count;
                        activeCountBadge.classList.remove('hidden');
                    } else {
                        activeCountBadge.classList.add('hidden');
                    }
                }
            }

            // Search form submission (Find Tasks button click or Enter key)
            if (searchForm) {
                searchForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    fetchTasks();
                });
            }

            // Filter form change (checkboxes & range slider)
            if (filterForm) {
                filterForm.addEventListener('change', function() {
                    fetchTasks();
                });
            }

            // Pagination link click interception
            if (tasksContainer) {
                tasksContainer.addEventListener('click', function(e) {
                    const link = e.target.closest('.pagination-links a');
                    if (link) {
                        e.preventDefault();
                        fetchTasks(link.href);
                        window.scrollTo({
                            top: tasksContainer.offsetTop - 120,
                            behavior: 'smooth'
                        });
                    }
                });
            }

            // Handle browser Back/Forward navigation
            window.addEventListener('popstate', function() {
                fetch(window.location.href, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        tasksContainer.innerHTML = data.html;
                        if (totalTasksCount && data.total !== undefined) {
                            totalTasksCount.innerText = data.total;
                        }
                        updateActiveBadge();
                    });
            });
        });

        function resetFilters(e) {
            if (e) e.preventDefault();
            window.location.href = "{{ route('tasks.index') }}";
        }
    </script>

</body>

</html>
