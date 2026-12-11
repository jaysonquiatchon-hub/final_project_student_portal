@component('mail::message')
# Enrollment Application Approved

Hello {{ $application->first_name }},

Your enrollment application (**{{ $application->application_number }}**) has been approved.

- **Student number:** {{ $application->student->student_id }}
- **Program:** {{ $application->program?->name ?? 'N/A' }}
- **Year Level:** {{ $application->year_level }}
- **Semester:** {{ $application->semester }}
- **School Year:** {{ $application->school_year }}

You can sign in to the Student Portal using these credentials:

- **Email:** {{ $application->email }}

@if ($temporaryPassword)
- **Temporary password:** {{ $temporaryPassword }}

For your security, change this temporary password immediately after your first login. The portal will require you to set a new password before you can continue.
@else
Your portal account already exists. Sign in using your current password.
@endif

@component('mail::button', ['url' => route('student.login')])
Student Login
@endcomponent

Thank you,<br>
{{ config('app.name') }}
@endcomponent