<x-layouts.app title="Student List">

    <div class="card">
        <h1>Student Management System</h1>
        <h2>Student List</h2>

        <a href="{{ route('students.create') }}" class="btn">
            Add New Student
        </a>
    </div>

    <div class="card">

        <!-- Search -->
        <input
            type="text"
            id="student-search"
            placeholder="Search students by name..."
        >

        <br><br>

        <!-- Student Table -->
        <table width="100%" cellpadding="10">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Date of Birth</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody id="student-table-body">
                <!-- Student data will load here using JavaScript -->
            </tbody>
        </table>

        <br>

        <!-- Pagination -->
        <div>
            <button type="button" id="student-previous">Previous</button>

            <span id="student-page">Page 1 of 1</span>

            <button type="button" id="student-next">Next</button>
        </div>

    </div>

    <script>
        const searchInput = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');

        const previousButton = document.querySelector('#student-previous');
        const nextButton = document.querySelector('#student-next');
        const pageLabel = document.querySelector('#student-page');

        const studentsDataUrl = @json(route('students.data'));

        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let searchTimeout;
        let studentController = null;

        // Load students from the server
        async function loadStudents() {

            // Cancel previous request
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            try {
                const params = new URLSearchParams({
                    search: searchInput.value,
                    page: currentStudentPage
                });

                const response = await fetch(
                    `${studentsDataUrl}?${params}`,
                    { signal: studentController.signal }
                );

                if (!response.ok) {
                    throw new Error('Failed to fetch students');
                }

                const data = await response.json();

                renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                updatePagination();

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Student loading error:', error);

                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="7">
                            Unable to load students. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        // Display students in the table
        function renderStudents(data) {

            if (data.students.length === 0) {
                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="7">No students found.</td>
                    </tr>
                `;
                return;
            }

            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.getAttribute('content');

            studentTableBody.innerHTML = data.students.map(student => `
                <tr>
                    <td>${student.id}</td>
                    <td>${student.name}</td>
                    <td>${student.email}</td>
                    <td>${student.phone}</td>
                    <td>${student.address ?? ''}</td>
                    <td>${student.date_of_birth ? student.date_of_birth.substring(0, 10) : ''}</td>

                    <td>
                        <a href="/students/${student.id}">View</a> |
                        <a href="/students/${student.id}/edit">Edit</a>

                        <form
                            action="/students/${student.id}"
                            method="POST"
                            class="inline-form"
                            onsubmit="return confirm('Are you sure you want to delete this student?')"
                        >
                            <input type="hidden" name="_token" value="${csrfToken ?? ''}">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit" class="btn">Delete</button>
                        </form>
                    </td>
                </tr>
            `).join('');
        }

        // Update pagination buttons and page number
        function updatePagination() {

            pageLabel.textContent =
                `Page ${currentStudentPage} of ${lastStudentPage}`;

            previousButton.disabled = currentStudentPage <= 1;
            nextButton.disabled = currentStudentPage >= lastStudentPage;
        }

        // Previous page
        previousButton.addEventListener('click', function() {

            if (currentStudentPage > 1) {
                currentStudentPage--;
                loadStudents();
            }
        });

        // Next page
        nextButton.addEventListener('click', function() {

            if (currentStudentPage < lastStudentPage) {
                currentStudentPage++;
                loadStudents();
            }
        });

        // Search with debounce
        searchInput.addEventListener('input', function() {

            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                currentStudentPage = 1;
                loadStudents();
            }, 300);
        });

        // Load students when page opens
        document.addEventListener('DOMContentLoaded', function() {
            loadStudents();
        });
    </script>

</x-layouts.app>