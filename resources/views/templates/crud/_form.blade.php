<x-lazy::form.section
    title="Profile"
    description="Name and email displayed across the directory and audit logs."
    aside
    divided
>
    <x-lazy::input
        name="name"
        label="Full name"
        placeholder="Nadia Pratama"
        :value="old('name', $user?->name)"
        required
    />

    <x-lazy::input
        name="email"
        type="email"
        label="Email address"
        placeholder="nadia@company.com"
        :value="old('email', $user?->email)"
        required
    />
</x-lazy::form.section>

<x-lazy::form.section
    title="Role & compensation"
    description="Access level, account state, and yearly base salary in USD."
    aside
>
    <x-lazy::form.grid cols="2">
        <x-lazy::select
            name="role"
            label="Role"
            :value="old('role', $user?->role ?? 'Member')"
            :options="[
                ['value' => 'Admin', 'label' => 'Admin'],
                ['value' => 'Engineer', 'label' => 'Engineer'],
                ['value' => 'Designer', 'label' => 'Designer'],
                ['value' => 'Reviewer', 'label' => 'Reviewer'],
                ['value' => 'Editor', 'label' => 'Editor'],
                ['value' => 'Viewer', 'label' => 'Viewer'],
                ['value' => 'Member', 'label' => 'Member'],
            ]"
            required
        />

        <x-lazy::select
            name="status"
            label="Status"
            :value="old('status', $user?->status ?? 'active')"
            :options="[
                ['value' => 'active', 'label' => 'Active'],
                ['value' => 'pending', 'label' => 'Pending'],
                ['value' => 'inactive', 'label' => 'Inactive'],
            ]"
            required
        />
    </x-lazy::form.grid>

    <x-lazy::number-input
        name="salary"
        label="Annual salary"
        prefix="$"
        :min="0"
        :step="1000"
        hint="Yearly base in USD"
        :value="old('salary', $user?->salary ?? 65000)"
        required
    />
</x-lazy::form.section>
