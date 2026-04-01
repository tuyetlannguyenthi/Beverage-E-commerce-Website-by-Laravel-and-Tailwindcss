@foreach ($categorys as $categoryitem)
    @php
        $categoryid = $categoryitem->id;
    @endphp
    <div class="mb-6">
        <div class="rounded-2xl bg-white ring-1 ring-gray-200 p-5">
            <h3 class="text-lg md:text-xl font-bold text-gray-900 tracking-wide mb-4">{{ mb_convert_case($categoryitem->name, MB_CASE_TITLE, 'UTF-8') }}</h3>
            <div class="pl-1">
                <x-sub-list-category :categoryid="$categoryid" />
            </div>
        </div>
    </div>
@endforeach 