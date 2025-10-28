<x-layout>
    <x-page-heading>New Job</x-page-heading>

    <x-forms.form method="POST" action="/jobs">

        <x-forms.input label="Title" name="title" placeholder="Web Developer..." />
        <x-forms.input label="Salary" name="salary" placeholder="SGD 40,000" />
        <x-forms.input label="Location" name="location" placeholder="Toa Payoh" />

        <x-forms.select label="Schedule" name="schedule">
            <option>Part Time</option>
            <option>Full Time</option>
        </x-forms.select>

        <x-forms.input label="URL" name="url" placeholder="https://acme.com/jobs" />

        <x-forms.checkbox label="Featured (Cost Extra)"  name="featured" />

        <x-forms.divider/>

        <x-forms.input label="Tags (comma separated)" name="tags" placeholder="ufo, cfo, efo" />
        <x-forms.button>Publish</x-forms.button>
    </x-forms.form>
</x-layout>
