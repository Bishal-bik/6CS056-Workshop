<x-layouts.app title="Course List">

    <div class="card">
        <h1>Course Management System</h1>
        <h2>Course List</h2>

        <a href="{{ route('courses.create') }}" class="btn">
            Add New Course
        </a>
    </div>

    <div class="card">
        <input
            type="text"
            id="course-search"
            placeholder="Search courses by name..."
        >

        <br><br>

        <table width="100%" cellpadding="10">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Duration</th>
                    <th>Fee</th>
                    <th>Difficulty</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody id="course-results">
                @forelse ($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->description }}</td>
                        <td>{{ $course->duration }}</td>
                        <td>Rs. {{ number_format((float) $course->fee, 2) }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                        <td>
                            <a href="{{ route('courses.show', $course) }}">View</a> |
                            <a href="{{ route('courses.edit', $course) }}">Edit</a>

                            <form
                                action="{{ route('courses.destroy', $course) }}"
                                method="POST"
                                class="inline-form"
                                onsubmit="return confirm('Are you sure you want to delete this course?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <br>

        <div>
            <button type="button" id="course-previous">Previous</button>
            <span id="course-page">
                Page {{ $courses->currentPage() }} of {{ $courses->lastPage() }}
            </span>
            <button type="button" id="course-next">Next</button>
        </div>
    </div>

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
                <tr>
                    <td>${escapeHtml(course.id)}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${escapeHtml(course.description)}</td>
                    <td>${escapeHtml(course.duration)}</td>
                    <td>Rs. ${escapeHtml(fee)}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Active' : 'Inactive'}</td>
                    <td>
                        <a href="${courseUrl}">View</a> |
                        <a href="${courseUrl}/edit">Edit</a>

                        <form
                            action="${courseUrl}"
                            method="POST"
                            class="inline-form"
                            onsubmit="return confirm('Are you sure you want to delete this course?')"
                        >
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit" class="btn">Delete</button>
                        </form>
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
                            <td colspan="8">No courses found.</td>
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
                        <td colspan="8">Unable to load courses. Please try again.</td>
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
