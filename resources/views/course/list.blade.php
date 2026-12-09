<script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');

    let searchTimeout;
    let courseController = null;

    async function searchCourses(search) {

        // Abort the previous request
        if (courseController) {
            courseController.abort();
        }

        // Create a new AbortController
        courseController = new AbortController();

        try {
            const params = new URLSearchParams({
                search: search
            });

            const response = await fetch(
                `{{ route('courses.search') }}?${params}`,
                {
                    signal: courseController.signal
                }
            );

            if (!response.ok) {
                throw new Error('Failed to fetch courses');
            }

            const courses = await response.json();

            if (courses.length === 0) {
                courseResults.innerHTML = `
                    <tr>
                        <td colspan="8">No courses found.</td>
                    </tr>
                `;
                return;
            }

            courseResults.innerHTML = courses
                .map(course => buildTableRow(course))
                .join('');

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            console.error('Course search error:', error);

            courseResults.innerHTML = `
                <tr>
                    <td colspan="8">
                        Unable to load courses. Please try again.
                    </td>
                </tr>
            `;
        }
    }

    function buildTableRow(course) {

        const csrfToken = document.querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content');

        return `
            <tr>
                <td>${course.id}</td>
                <td>${course.name}</td>
                <td>${course.description ?? ''}</td>
                <td>${course.duration}</td>
                <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                <td>${course.difficulty}</td>
                <td>${course.is_active ? 'Active' : 'Inactive'}</td>

                <td>
                    <a href="/courses/${course.id}">View</a> |
                    <a href="/courses/${course.id}/edit">Edit</a>

                    <form action="/courses/${course.id}" method="POST"
                        class="inline-form"
                        onsubmit="return confirm('Are you sure you want to delete this record?')">

                        <input type="hidden" name="_token"
                            value="${csrfToken}" autocomplete="off">

                        <input type="hidden" name="_method" value="DELETE">

                        <button type="submit" class="btn">Delete</button>
                    </form>
                </td>
            </tr>
        `;
    }

    // Debouncing
    searchInput.addEventListener('input', function() {

        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(() => {
            searchCourses(this.value);
        }, 300);

    });
</script>