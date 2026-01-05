import { Component, OnInit } from '@angular/core';
import { FormBuilder, FormGroup, Validators } from '@angular/forms';
import { UsersService } from './users.service';
import { User } from './users.model';

@Component({
  selector: 'app-users',
  templateUrl: './users.component.html',
  styleUrls: ['./users.component.css']
})
export class UsersComponent implements OnInit {
  users: User[] = [];
  form: FormGroup;
  editingId: number | null = null;
  loading = false;
  saving = false;
  errorMsg = '';
  successMsg = '';

  constructor(private usersService: UsersService, private fb: FormBuilder) {
    this.form = this.fb.group({
      username: ['', [Validators.required, Validators.maxLength(50)]],
      password: ['', [Validators.required, Validators.minLength(8), Validators.maxLength(80)]],
      email: ['', [Validators.required, Validators.email, Validators.maxLength(100)]],
      nama: ['', [Validators.required, Validators.maxLength(100)]],
      hakakses: ['', [Validators.required, Validators.maxLength(20)]],
      kdklinik: ['', [Validators.required, Validators.maxLength(10)]],
      kdcabang: ['', [Validators.required, Validators.maxLength(10)]],
    });
  }

  ngOnInit(): void {
    this.loadUsers();
  }

  loadUsers(): void {
    this.loading = true;
    this.errorMsg = '';
    this.usersService.list().subscribe({
      next: (data) => {
        this.users = data;
        this.loading = false;
      },
      error: (err) => {
        this.errorMsg = 'Failed to load users';
        this.loading = false;
      }
    });
  }

  startCreate(): void {
    this.editingId = null;
    this.successMsg = '';
    this.errorMsg = '';
    this.form.reset();
  }

  startEdit(user: User): void {
    this.editingId = user.id ?? null;
    this.successMsg = '';
    this.errorMsg = '';
    this.form.reset({
      username: user.username,
      password: '',
      email: user.email,
      nama: user.nama,
      hakakses: user.hakakses,
      kdklinik: user.kdklinik,
      kdcabang: user.kdcabang,
    });
  }

  cancelEdit(): void {
    this.editingId = null;
    this.form.reset();
  }

  save(): void {
    if (this.form.invalid) {
      this.form.markAllAsTouched();
      return;
    }
    this.saving = true;
    this.errorMsg = '';
    this.successMsg = '';

    const payload: User = this.form.value;
    if (this.editingId == null) {
      this.usersService.create(payload).subscribe({
        next: () => {
          this.successMsg = 'User created';
          this.saving = false;
          this.form.reset();
          this.loadUsers();
        },
        error: () => {
          this.errorMsg = 'Failed to create user';
          this.saving = false;
        }
      });
    } else {
      const updatePayload: Partial<User> = { ...payload };
      // If password left empty on edit, do not send it
      if (!updatePayload.password) {
        delete updatePayload.password;
      }
      this.usersService.update(this.editingId, updatePayload).subscribe({
        next: () => {
          this.successMsg = 'User updated';
          this.saving = false;
          this.editingId = null;
          this.form.reset();
          this.loadUsers();
        },
        error: () => {
          this.errorMsg = 'Failed to update user';
          this.saving = false;
        }
      });
    }
  }

  remove(user: User): void {
    if (!user.id) return;
    if (!confirm('Delete this user?')) return;
    this.errorMsg = '';
    this.successMsg = '';
    this.usersService.delete(user.id).subscribe({
      next: () => {
        this.successMsg = 'User deleted';
        this.loadUsers();
      },
      error: () => {
        this.errorMsg = 'Failed to delete user';
      }
    });
  }

  controlInvalid(name: string): boolean {
    const ctrl = this.form.get(name);
    return !!ctrl && ctrl.invalid && (ctrl.dirty || ctrl.touched);
  }
}

