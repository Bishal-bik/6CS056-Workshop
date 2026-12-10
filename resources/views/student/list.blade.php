<x-layouts.app title="Student List">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-600">Manage student profiles and contact information.</p>
        </div>
        <a href="{{ route('students.create') }}" class="inline-flex w-full justify-center rounded-md bg-blue-600 px-4 py-2.5 font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">
            Add New Student
        </a>
    </div>

    <section class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <label for="student-search" class="mb-1.5 block text-sm font-medium text-gray-700">Search students</label>
        <input
            type="text"
            id="student-search"
            placeholder="Search students by name..."
            aria-label="Search students"
            class="mb-5 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 sm:max-w-sm"
        >

        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px] text-left text-sm">
                <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-600">
                    <tr>
                        <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3">ID</th>
                        <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3">Name</th>
                        <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3">Email</th>
                        <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3">Phone</th>
                        <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3">Address</th>
                        <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3">Date of Birth</th>
                        <th class="whitespace-nowrap border-b border-gray-200 px-4 py-3">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body" class="divide-y divide-gray-100">
                    <!-- Student data will load here using JavaScript -->
                </tbody>
            </table>
        </div>

        <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 pt-4">
            <button type="button" id="student-previous" class="cursor-pointer rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">Previous</button>
            <span id="student-page" class="text-sm text-gray-600">Page 1 of 1</span>
            <button type="button" id="student-next" class="cursor-pointer rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">Next</button>
        </div>
    </section>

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
                        <td colspan="7" class="px-4 py-8 text-center text-red-600">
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
                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">No students found.</td>
                    </tr>
                `;
                return;
            }

            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.getAttribute('content');

            studentTableBody.innerHTML = data.students.map(student => `
                <tr class="hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3 text-gray-600">${student.id}</td>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">${student.name}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-600">${student.email}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-600">${student.phone}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-600">${student.address ?? ''}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-600">${student.date_of_birth ? student.date_of_birth.substring(0, 10) : ''}</td>

                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center gap-3">
                        <a href="/students/${student.id}" class="font-medium text-blue-700 hover:text-blue-900 hover:underline">View</a>
                        <a href="/students/${student.id}/edit" class="font-medium text-blue-700 hover:text-blue-900 hover:underline">Edit</a>

                        <form
                            action="/students/${student.id}"
                            method="POST"
                            class="inline-form"
                            onsubmit="return confirm('Are you sure you want to delete this student?')"
                        >
                            <input type="hidden" name="_token" value="${csrfToken ?? ''}">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit" class="cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700">Delete</button>
                        </form>
                        </div>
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