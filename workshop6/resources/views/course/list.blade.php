<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Manage the courses offered by the institute.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Add Course</a>
    </div>

    <div class="mb-4 max-w-md">
        <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name..." class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30">
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full min-w-[640px] divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">ID</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Name</th>
                @if(auth()->user()->isAdmin())<th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Owner</th>@endif
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Duration</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Fee</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Difficulty</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Active</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Actions</th>
            </tr>
        </thead>
        <tbody id="course-results" class="divide-y divide-gray-200 bg-white">
            @forelse($courses as $course)
                <tr class="hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $course->id }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $course->name }}</td>
                    @if(auth()->user()->isAdmin())<td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $course->user?->name }}</td>@endif
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $course->duration }} weeks</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ number_format($course->fee, 2) }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ ucfirst($course->difficulty) }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">
                        <a href="{{ route('courses.show', $course) }}" class="mr-3 font-medium text-blue-600 hover:text-blue-800 hover:underline">View</a>
                        <a href="{{ route('courses.edit', $course) }}" class="mr-3 font-medium text-blue-600 hover:text-blue-800 hover:underline">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->isAdmin() ? 8 : 7 }}" class="px-4 py-6 text-center text-sm text-gray-500">>No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>

    <script>
        const isAdmin = @json(auth()->user()->isAdmin());
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const colspan = isAdmin ? 8 : 7;

        let searchTimeout;
        let courseController = null;

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        function showMessage(message) {
            courseResults.innerHTML = `<tr><td colspan="${colspan}" class="px-4 py-6 text-center text-sm text-gray-500">${escapeHtml(message)}</td></tr>`;
        }

        async function searchCourses(search) {
            courseController?.abort();
            courseController = new AbortController();

            const params = new URLSearchParams({ search });

            try {
                const response = await fetch(`{{ route('courses.search') }}?${params}`, {
                    headers: { Accept: 'application/json' },
                    signal: courseController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Server responded with ${response.status}`);
                }

                const courses = await response.json();

                courseResults.innerHTML = courses.length
                    ? courses.map(buildTableRow).join('')
                    : `<tr><td colspan="${colspan}" class="px-4 py-6 text-center text-sm text-gray-500">No courses found.</td></tr>`;
            } catch (error) {
                if (error.name === 'AbortError') return;
                showMessage('Could not load courses. Please try again.');
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => searchCourses(this.value), 300);
        });

        function buildTableRow(course) {
            return `
                <tr class="hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${course.id}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${escapeHtml(course.name)}</td>
                    ${isAdmin ? `<td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${escapeHtml(course.user?.name)}</td>` : ''}
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${course.duration} weeks</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${Number(course.fee).toFixed(2)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${escapeHtml(course.difficulty.charAt(0).toUpperCase() + course.difficulty.slice(1))}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">
                        <a href="/courses/${course.id}" class="mr-3 font-medium text-blue-600 hover:text-blue-800 hover:underline">View</a>
                        <a href="/courses/${course.id}/edit" class="mr-3 font-medium text-blue-600 hover:text-blue-800 hover:underline">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inline-form inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>
</x-layouts.app>
