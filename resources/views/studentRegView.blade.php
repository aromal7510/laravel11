<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap JS  ✅ REQUIRED FOR MODAL -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
</head>
<body>

<div class="container">
    <h3>Student Registration</h3>

    <!-- Add Student Button -->
    <button class="btn btn-primary" data-toggle="modal" data-target="#studentModal">
        Add Student
    </button>

    <br><br>

    <!-- Student Table -->
    <table id="studentTable" class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Student ID</th>
                <th>Name</th>
                <th>Course</th>
                <th>Phone</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<!-- ================= MODAL ================= -->
<div class="modal fade" id="studentModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Student Form</h4>
            </div>

            <div class="modal-body">
                <input type="hidden" id="editIndex">

                <div class="form-group">
                    <label>Student ID</label>
                    <input type="text" id="studentId" class="form-control">
                </div>

                <div class="form-group">
                    <label>Name</label>
                    <input type="text" id="studentName" class="form-control">
                </div>

                <div class="form-group">
                    <label>Course</label>
                    <input type="text" id="course" class="form-control">
                </div>

                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" id="phone" class="form-control">
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-success" onclick="saveStudent()">Save</button>
                <button class="btn btn-default" data-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>

<!-- ================= SCRIPT ================= -->
<script>
let students = JSON.parse(localStorage.getItem("students")) || [];

$(document).ready(function () {
    $('#studentTable').DataTable();
    loadStudents();
});

/* LOAD STUDENTS */
function loadStudents() {
    let tbody = $('#studentTable tbody');
    tbody.empty();

    students.forEach((s, i) => {
        tbody.append(`
            <tr>
                <td>${i + 1}</td>
                <td>${s.studentId}</td>
                <td>${s.name}</td>
                <td>${s.course}</td>
                <td>${s.phone}</td>
                <td>
                    <button class="btn btn-warning btn-sm" onclick="editStudent(${i})">
                        Edit
                    </button>
                </td>
                <td>
                    <button class="btn btn-danger btn-sm" onclick="deleteStudent(${i})">
                        Delete
                    </button>
                </td>
            </tr>
        `);
    });
}

/* SAVE / UPDATE */
function saveStudent() {

    let id = $('#studentId').val();
    let name = $('#studentName').val();
    let course = $('#course').val();
    let phone = $('#phone').val();
    let editIndex = $('#editIndex').val();

    if (!id || !name) {
        alert("Student ID and Name required");
        return;
    }

    let data = { studentId: id, name, course, phone };

    if (editIndex === "") {
        students.push(data);   // INSERT
    } else {
        students[editIndex] = data;   // UPDATE
    }

    localStorage.setItem("students", JSON.stringify(students));

    $('#studentModal').modal('hide');
    clearForm();
    loadStudents();
}

/* EDIT */
function editStudent(index) {
    let s = students[index];

    $('#studentId').val(s.studentId);
    $('#studentName').val(s.name);
    $('#course').val(s.course);
    $('#phone').val(s.phone);
    $('#editIndex').val(index);

    $('#studentModal').modal('show');
}

/* DELETE */
function deleteStudent(index) {
    if (!confirm("Delete this student?")) return;

    students.splice(index, 1);
    localStorage.setItem("students", JSON.stringify(students));
    loadStudents();
}

/* CLEAR FORM */
function clearForm() {
    $('#studentId,#studentName,#course,#phone,#editIndex').val('');
}
</script>

</body>
</html>
