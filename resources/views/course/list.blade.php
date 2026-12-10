<x-layouts.app title="Course List">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-600">Manage course details, availability, and fees.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="inline-flex w-full justify-center rounded-md bg-blue-600 px-4 py-2.5 font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">
            Add New Course
        </a>
    </div>

    <section class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <label for="course-search" class="mb-1.5 block text-sm font-medium text-gray-700">Search courses</label>
        <input
            type="text"
            id="course-search"
            placeholder="Search courses by name..."
            class="mb-5 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 sm:max-w-sm"
        >

        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px] text-left text-sm">
                <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-600">
                    <tr>
                        <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3">ID</th>
                        <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3">Name</th>
                        <th class="border-b border-gray-200 px-4 py-3">Description</th>
                        <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3">Duration</th>
                        <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3">Fee</th>
                        <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3">Difficulty</th>
                        <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3">Status</th>
                        <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results" class="divide-y divide-gray-100">
                    @forelse ($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $course->id }}</td>
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="max-w-xs px-4 py-3 text-gray-600">{{ $course->description }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $course->duration }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-600">Rs. {{ number_format((float) $course->fee, 2) }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $course->difficulty }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('courses.show', $course) }}" class="font-medium text-blue-700 hover:text-blue-900 hover:underline">View</a>
                                    <a href="{{ route('courses.edit', $course) }}" class="font-medium text-blue-700 hover:text-blue-900 hover:underline">Edit</a>

                                    <form
                                        action="{{ route('courses.destroy', $course) }}"
                                        method="POST"
                                        class="inline-form"
                                        onsubmit="return confirm('Are you sure you want to delete this course?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 pt-4">
            <button type="button" id="course-previous" class="cursor-pointer rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">Previous</button>
            <span id="course-page" class="text-sm text-gray-600">
                Page {{ $courses->currentPage() }} of {{ $courses->lastPage() }}
            </span>
            <button type="button" id="course-next" class="cursor-pointer rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">Next</button>
        </div>
    </section>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const previousButton = document.querySelector('#course-previous');
        const nextButton = document.querySelector('#course-next');
        const pageLabel = document.querySelector('#course-page');
        const courseSearchUrl = @json(route('courses.search'));
        const courseIndexUrl = @json(route('courses.index'));
        const csrfToken = @json(csrf_token());

        let currentCoursePage = @json($courses->currentPage());
        let lastCoursePage = @json($courses->lastPage());
        let searchTimeout;
        let courseController = null;

        function updatePagination() {
            pageLabel.textContent =
                `Page ${currentCoursePage} of ${lastCoursePage}`;

            previousButton.disabled = currentCoursePage <= 1;
            nextButton.disabled = currentCoursePage >= lastCoursePage;
        }

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[character]);
        }

        function buildTableRow(course) {
            const courseUrl = `${courseIndexUrl}/${encodeURIComponent(course.id)}`;
            const fee = Number(course.fee).toFixed(2);

            return `
                <tr class="hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3 text-gray-600">${escapeHtml(course.id)}</td>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                    <td class="max-w-xs px-4 py-3 text-gray-600">${escapeHtml(course.description)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-600">${escapeHtml(course.duration)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-600">Rs. ${escapeHtml(fee)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-600">${escapeHtml(course.difficulty)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-600">${course.is_active ? 'Active' : 'Inactive'}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center gap-3">
                        <a href="${courseUrl}" class="font-medium text-blue-700 hover:text-blue-900 hover:underline">View</a>
                        <a href="${courseUrl}/edit" class="font-medium text-blue-700 hover:text-blue-900 hover:underline">Edit</a>

                        <form
                            action="${courseUrl}"
                            method="POST"
                            class="inline-form"
                            onsubmit="return confirm('Are you sure you want to delete this course?')"
                        >
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit" class="cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700">Delete</button>
                        </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        async function searchCourses(search, page = currentCoursePage) {
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            try {
                const params = new URLSearchParams({ search, page });
                const response = await fetch(
                    `${courseSearchUrl}?${params}`,
                    { signal: courseController.signal }
                );

                if (!response.ok) {
                    throw new Error('Failed to fetch courses');
                }

                const data = await response.json();
                currentCoursePage = data.current_page;
                lastCoursePage = data.last_page;
                updatePagination();

                if (data.courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-500">No courses found.</td>
                        </tr>
                    `;
                    return;
                }

                courseResults.innerHTML = data.courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Course search error:', error);
                courseResults.innerHTML = `
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-red-600">Unable to load courses. Please try again.</td>
                    </tr>
                `;
            }
        }

        previousButton.addEventListener('click', function() {
            if (currentCoursePage > 1) {
                searchCourses(searchInput.value, currentCoursePage - 1);
            }
        });

        nextButton.addEventListener('click', function() {
            if (currentCoursePage < lastCoursePage) {
                searchCourses(searchInput.value, currentCoursePage + 1);
            }
        });

        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(this.value, 1);
            }, 300);
        });

        updatePagination();
    </script>

</x-layouts.app>
