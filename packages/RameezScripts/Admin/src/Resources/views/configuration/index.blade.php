<x-admin::layouts>
    <!-- Title of the page. -->
    <x-slot:title>
        {{ menu()->getLabel('configuration', 'admin::app.configuration.index.title') }}
    </x-slot>

    {!! view_render_event('admin.configuration.index.header.before') !!}

    @php
        // config key -> fa icon / section look
        $rsIco = ['general.general' => 'fa-globe', 'general.settings' => 'fa-screwdriver-wrench', 'general.magic_ai' => 'fa-wand-magic-sparkles', 'email.imap' => 'fa-inbox'];
        $rsSec = ['general' => ['fa-gear', 'blue'], 'email' => ['fa-envelope', 'orange']];
        $groups = [];

        foreach (system_config()->getItems() as $item) {
            [$icon, $tone] = $rsSec[$item->getKey()] ?? ['fa-sliders', 'slate'];
            $items = [];

            foreach ($item->getChildren() as $key => $child) {
                $items[] = [$rsIco[$item->getKey() . '.' . $key] ?? 'fa-sliders', $child->getName(), $child->getInfo(), route('admin.configuration.index', $item->getKey() . '/' . $key)];
            }

            $groups[] = ['id' => $item->getKey(), 'title' => $item->getName(), 'info' => $item->getInfo(), 'icon' => $icon, 'tone' => $tone, 'items' => $items];
        }
    @endphp

    <!-- Heading of the page -->
    <div class="rs-hub-head">
        <div>
            <x-admin::breadcrumbs name="configuration" />

            <h1>{{ menu()->getLabel('configuration', 'admin::app.configuration.index.title') }}</h1>
            <p>App-wide options: language, logo, colours, AI and the mail account.</p>
        </div>

        {!! view_render_event('admin.configuration.index.header.configuration_search.before') !!}

        <!-- Configuration Search Bar Vue Component -->
        <v-configuration-search>
            <div class="relative flex w-[420px] max-w-full items-center">
                <input type="text" class="block w-full rounded-lg border border-gray-300 bg-white px-10 py-1.5 leading-6" placeholder="@lang('admin::app.configuration.index.search')">
            </div>
        </v-configuration-search>

        {!! view_render_event('admin.configuration.index.header.configuration_search.after') !!}
    </div>

    {!! view_render_event('admin.configuration.index.header.after') !!}

    {!! view_render_event('admin.configuration.index.content.before') !!}

    @include('admin::rs-hub', ['groups' => $groups, 'filter' => false])

    {!! view_render_event('admin.configuration.index.content.after') !!}

    @pushOnce('scripts')
        <script type="text/x-template" id="v-configuration-search-template">
            <div class="rs-ms relative flex w-[420px] max-w-full items-center">
                <i class="rs-ms-ico fa-solid fa-magnifying-glass"></i>

                <input 
                    type="text"
                    class="rs-ms-input peer block w-full rounded-lg border border-gray-300 bg-white px-10 py-1.5 leading-6 text-gray-600 transition-all hover:border-gray-400 focus:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400 dark:focus:border-gray-400"
                    :class="{'border-gray-400': isDropdownOpen}"
                    placeholder="@lang('admin::app.configuration.index.search')"
                    v-model.lazy="searchTerm"
                    @click="searchTerm.length >= 2 ? isDropdownOpen = true : {}"
                    v-debounce="500"
                >

                <div
                    class="absolute top-10 z-10 w-full rounded-lg border bg-white shadow-[0px_0px_0px_0px_rgba(0,0,0,0.10),0px_1px_3px_0px_rgba(0,0,0,0.10),0px_5px_5px_0px_rgba(0,0,0,0.09),0px_12px_7px_0px_rgba(0,0,0,0.05),0px_22px_9px_0px_rgba(0,0,0,0.01),0px_34px_9px_0px_rgba(0,0,0,0.00)] dark:border-gray-800 dark:bg-gray-900"
                    v-if="isDropdownOpen"
                >
                    <template v-if="isLoading">
                        <div class="shimmer flex h-[42px] w-full rounded-md"></div>
                    </template>

                    <template v-else>
                        <div class="grid max-h-[400px] overflow-y-auto">
                            <a
                                :href="category.url"
                                class="cursor-pointer border-b p-4 text-sm font-semibold text-gray-600 last:border-b-0 hover:bg-gray-100 dark:border-gray-800 dark:text-gray-300 dark:hover:bg-gray-950"
                                v-for="category in searchedResults.data"
                            >
                                @{{ category.title }}
                            </a>

                            <div
                                class="p-4 text-sm font-semibold text-gray-600 dark:text-gray-300"
                                v-if="searchedResults.data.length === 0"
                            >
                                @lang('No results found.')
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </script>

        <script type="module">
            app.component('v-configuration-search', {
                template: '#v-configuration-search-template',
                
                data() {
                    return {
                        isDropdownOpen: false,

                        isLoading: false,

                        searchTerm: '',

                        searchedResults: [],
                    };
                },

                watch: {
                    searchTerm(newVal, oldVal) {
                        this.search();
                    },
                },

                created() {
                    window.addEventListener('click', this.handleFocusOut);
                },

                beforeDestroy() {
                    window.removeEventListener('click', this.handleFocusOut);
                },

                methods: {
                    search() {
                        if (this.searchTerm.length <= 1) {
                            this.searchedResults = [];

                            this.isDropdownOpen = false;

                            return;
                        }

                        this.isDropdownOpen = true;

                        this.isLoading = true;
                        
                        this.$axios.get("{{ route('admin.configuration.search') }}", {
                                params: {query: this.searchTerm}
                            })
                            .then((response) => {
                                this.searchedResults = response.data;

                                this.isLoading = false;
                            })
                            .catch((error) => {});
                    },

                    handleFocusOut(e) {
                        if (! this.$el.contains(e.target)) {
                            this.isDropdownOpen = false;
                        }
                    },
                },
            });
        </script>
    @endpushOnce
</x-admin::layouts>
