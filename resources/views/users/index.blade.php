@extends('layouts.header')

@section('content')
<div class="container">
    <h2>User Management</h2>
    <button class="btn btn-primary mb-3" id="btnAddUser">Add User</button>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="userTable">
            @foreach($users as $user)
                <tr data-id="{{ $user->id }}">
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @if($user->status)
                            <span class="badge badge-success">Active</span>
                        @else
                            <span class="badge badge-danger">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <button class="btn btn-sm btn-info btnEdit" data-id="{{ $user->id }}">Edit</button>
                        <button class="btn btn-sm btn-warning btnToggle" data-id="{{ $user->id }}">
                            {{ $user->status ? 'Deactivate' : 'Activate' }}
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- MODAL: Add/Edit User -->
<div class="modal fade" id="userModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle">Add User</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="userForm">
        @csrf
        <input type="hidden" name="_method" id="formMethod" value="POST">
        <input type="hidden" name="user_id" id="user_id">

        <div class="modal-body">
          <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" id="name" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" id="email" class="form-control" required>
          </div>

          <div class="form-group password-group">
            <label>Password</label>
            <input type="password" name="password" id="password" class="form-control">
          </div>
          <div class="form-group password-group">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary" id="btnSave">Save</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function() {
    // Show Add User Modal
    $('#btnAddUser').click(function() {
        $('#userForm')[0].reset();
        $('#formMethod').val('POST');
        $('#user_id').val('');
        $('#modalTitle').text('Add User');
        $('.password-group').show();
        $('#userModal').modal('show');
    });

    // Edit User
    $('.btnEdit').click(function() {
        var id = $(this).data('id');
        $.get('/users/' + id + '/edit', function(user) {
            $('#formMethod').val('PUT');
            $('#user_id').val(user.id);
            $('#name').val(user.name);
            $('#email').val(user.email);
            $('.password-group').hide(); // hide password fields for edit
            $('#modalTitle').text('Edit User');
            $('#userModal').modal('show');
        });
    });

    // Submit Form
    $('#userForm').submit(function(e) {
        e.preventDefault();
        let id = $('#user_id').val();
        let method = $('#formMethod').val();
        let url = (method === 'POST') ? '/users' : '/users/' + id;

        $.ajax({
            url: url,
            type: method === 'POST' ? 'POST' : 'PUT',
            data: $(this).serialize(),
            success: function(response) {
                alert(response.message);
                location.reload();
            },
            error: function(xhr) {
                alert('Something went wrong.');
            }
        });
    });

    // Toggle User Status
    $('.btnToggle').click(function() {
        var id = $(this).data('id');
        $.ajax({
            url: '/users/' + id + '/toggle-status',
            type: 'PATCH',
            data: { _token: '{{ csrf_token() }}' },
            success: function(response) {
                alert(response.message);
                location.reload();
            }
        });
    });
});
</script>
@endsection
