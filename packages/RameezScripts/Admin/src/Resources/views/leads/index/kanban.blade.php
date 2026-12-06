{!! view_render_event('admin.leads.index.kanban.before') !!}

<!-- Kanban Vue Component -->
<v-leads-kanban ref="leadsKanban">
    <div class="flex flex-col gap-4">
        <!-- Shimmer -->
        <x-admin::shimmer.leads.index.kanban />
    </div>
</v-leads-kanban>

{!! view_render_event('admin.leads.index.kanban.after') !!}

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-leads-kanban-template"
    >
        <template v-if="isLoading">
            <div class="flex flex-col gap-4">
                <x-admin::shimmer.leads.index.kanban />
            </div>
        </template>

        <template v-else>
            <div class="flex flex-col gap-4">
                @include('admin::leads.index.kanban.toolbar')

                {!! view_render_event('admin.leads.index.kanban.content.before') !!}

                <!-- pipeline totals -->
                <div class="rs-kb-stats">
                    <span><i class="fa-solid fa-layer-group"></i> <b>@{{ boardStats.leads }}</b> leads</span>
                    <span><i class="fa-solid fa-sack-dollar"></i> <b>@{{ $admin.formatPrice(boardStats.open) }}</b> in open stages</span>
                    <span class="rs-kb-stat-won"><i class="fa-solid fa-trophy"></i> <b>@{{ $admin.formatPrice(boardStats.won) }}</b> won</span>
                    <span class="rs-kb-stat-lost"><i class="fa-solid fa-circle-xmark"></i> <b>@{{ $admin.formatPrice(boardStats.lost) }}</b> lost</span>
                </div>

                <div class="rs-kb-board">
                    <!-- Stage Columns -->
                    <div
                        class="rs-kb-col"
                        v-for="(stage, sortKey, stageIdx) in stageLeads"
                        :style="{ '--stage': stageColor(stage, stageIdx) }"
                    >
                        {!! view_render_event('admin.leads.index.kanban.content.stage.header.before') !!}

                        <!-- Stage Header -->
                        <div class="rs-kb-head">
                            <div class="rs-kb-head-top">
                                <span class="rs-kb-dot"></span>

                                <span class="rs-kb-name">@{{ stage.name }}</span>

                                <span class="rs-kb-count">@{{ stage.leads.meta.total }}</span>

                                @if (bouncer()->hasPermission('leads.create'))
                                    <a
                                        :href="'{{ route('admin.leads.create') }}' + '?stage_id=' + stage.id"
                                        class="rs-kb-add"
                                        :title="'Add lead to ' + stage.name"
                                        :aria-label="'Add lead to ' + stage.name"
                                        target="_blank"
                                    >
                                        <i class="fa-solid fa-plus"></i>
                                    </a>
                                @endif
                            </div>

                            <!-- Stage Amount + share of the board -->
                            <div class="rs-kb-head-sum">
                                <b>@{{ $admin.formatPrice(stage.lead_value) }}</b>
                                <small>@{{ stageShare(stage) }}%</small>
                            </div>

                            <div class="rs-kb-bar">
                                <i :style="{ width: stageShare(stage) + '%' }"></i>
                            </div>
                        </div>

                        {!! view_render_event('admin.leads.index.kanban.content.stage.header.after') !!}

                        {!! view_render_event('admin.leads.index.kanban.content.stage.body.before') !!}

                        <!-- Draggable Stage Lead Cards -->
                        <draggable
                            class="rs-kb-list"
                            ghost-class="draggable-ghost"
                            handle=".lead-item"
                            v-bind="{animation: 200}"
                            :list="stage.leads.data"
                            item-key="id"
                            group="leads"
                            :disabled="{{ bouncer()->hasPermission('leads.edit') ? 'false' : 'true' }}"
                            @scroll="handleScroll(stage, $event)"
                            @change="handleUpdate(stage, $event)"
                        >
                            <template #header>
                                <div
                                    class="rs-kb-empty"
                                    v-if="! stage.leads.data.length"
                                >
                                    <i class="fa-regular fa-folder-open"></i>

                                    <p>No leads in @{{ stage.name }}</p>

                                    <small>Drag a lead here or add a new one.</small>

                                    @if (bouncer()->hasPermission('leads.create'))
                                        <a :href="'{{ route('admin.leads.create') }}' + '?stage_id=' + stage.id">
                                            <i class="fa-solid fa-plus"></i> @lang('admin::app.leads.index.kanban.create-lead-btn')
                                        </a>
                                    @endif
                                </div>
                            </template>

                            <!-- Lead Card -->
                            <template #item="{ element, index }">
                                {!! view_render_event('admin.leads.index.kanban.content.stage.body.card.before') !!}

                                <a
                                    class="lead-item rs-kb-card"
                                    :href="'{{ route('admin.leads.view', 'replaceId') }}'.replace('replaceId', element.id)"
                                >
                                    {!! view_render_event('admin.leads.index.kanban.content.stage.body.card.title.before') !!}

                                    <!-- Title + rotten flag -->
                                    <div class="rs-kb-card-top">
                                        <p class="rs-kb-title">@{{ element.title }}</p>

                                        <span
                                            class="rs-kb-rot"
                                            v-if="cardFields.rottenDays && element.rotten_days > 0"
                                            :title="rottenLabel(element.rotten_days)"
                                        >
                                            <i class="fa-solid fa-hourglass-half"></i> @{{ element.rotten_days }}d
                                        </span>
                                    </div>

                                    {!! view_render_event('admin.leads.index.kanban.content.stage.body.card.title.after') !!}

                                    <!-- Value -->
                                    <p
                                        class="rs-kb-value"
                                        v-if="cardFields.leadValue"
                                    >
                                        @{{ element.formatted_lead_value }}
                                    </p>

                                    {!! view_render_event('admin.leads.index.kanban.content.stage.body.card.header.before') !!}

                                    <!-- Contact -->
                                    <div
                                        class="rs-kb-person"
                                        v-if="cardFields.contactPerson"
                                    >
                                        <x-admin::avatar ::name="element.person ? element.person.name : 'Unknown'" />

                                        <div>
                                            <span>@{{ element.person ? element.person.name : 'Unknown' }}</span>

                                            <small v-if="element.person && element.person.organization">
                                                <i class="fa-regular fa-building"></i> @{{ element.person.organization.name }}
                                            </small>
                                        </div>
                                    </div>

                                    {!! view_render_event('admin.leads.index.kanban.content.stage.body.card.header.after') !!}

                                    <!-- Chips -->
                                    <div class="rs-kb-chips">
                                        <span
                                            class="rs-kb-chip"
                                            v-if="cardFields.assignedUser && element.user"
                                            title="Owner"
                                        >
                                            <i class="fa-solid fa-user-tie"></i> @{{ element.user.name }}
                                        </span>

                                        <span
                                            class="rs-kb-chip"
                                            :class="{ 'rs-kb-late': isLate(element) }"
                                            v-if="element.expected_close_date"
                                            title="Expected close date"
                                        >
                                            <i class="fa-regular fa-calendar"></i> @{{ shortDate(element.expected_close_date) }}
                                        </span>

                                        <span
                                            class="rs-kb-chip"
                                            v-if="cardFields.source && element.source"
                                            title="Source"
                                        >
                                            <i class="fa-solid fa-bullhorn"></i> @{{ element.source.name }}
                                        </span>

                                        <span
                                            class="rs-kb-chip"
                                            v-if="cardFields.type && element.type"
                                            title="Type"
                                        >
                                            <i class="fa-solid fa-tag"></i> @{{ element.type.name }}
                                        </span>

                                        <!-- Tags -->
                                        <template v-if="cardFields.tags">
                                            <template v-for="tag in element.tags">
                                                {!! view_render_event('admin.leads.index.kanban.content.stage.body.card.tag.before') !!}

                                                <span
                                                    class="rs-kb-chip"
                                                    :style="{
                                                        backgroundColor: tag.color,
                                                        color: tagTextColor[tag.color]
                                                    }"
                                                >
                                                    @{{ tag.name }}
                                                </span>

                                                {!! view_render_event('admin.leads.index.kanban.content.stage.body.card.tag.after') !!}
                                            </template>
                                        </template>
                                    </div>
                                </a>

                                {!! view_render_event('admin.leads.index.kanban.content.stage.body.card.after') !!}
                            </template>
                        </draggable>

                        {!! view_render_event('admin.leads.index.kanban.content.stage.body.after') !!}
                    </div>
                </div>

                {!! view_render_event('admin.leads.index.kanban.content.after') !!}
            </div>

            <!-- Show modal for additional information while updating the leads into won or lost stage. -->
            <x-admin::form
                v-slot="{ meta, errors, handleSubmit }"
                as="div"
                ref="stageUpdateForm"
                >
                <form @submit="handleSubmit($event, handleFormSubmit)">
                    <!-- Modal -->
                    <x-admin::modal
                        ref="stageUpdateModal"
                        @toggle="handleCloseModal"
                    >
                        <!-- Header -->
                        <x-slot:header>
                            <h3 class="text-base font-semibold dark:text-white">
                                @lang('admin::app.leads.index.kanban.stages.need-more-info')
                            </h3>
                        </x-slot>

                        <!-- Content -->
                        <x-slot:content>
                            <x-admin::form.control-group.control
                                type="hidden"
                                name="lead_pipeline_stage_id"
                                ::value="finalized.stage.id"
                            />

                            <!-- Won Value -->
                            <template v-if="finalized.stage.code == 'won'">
                                <x-admin::form.control-group>
                                    <x-admin::form.control-group.label>
                                        @lang('admin::app.leads.index.kanban.stages.won-value')
                                    </x-admin::form.control-group.label>

                                    <x-admin::form.control-group.control
                                        type="price"
                                        name="lead_value"
                                        ::value="finalized.lead.lead_value"
                                    />
                                </x-admin::form.control-group>
                            </template>

                            <!-- Lost Reason -->
                            <template v-else>
                                <x-admin::form.control-group>
                                    <x-admin::form.control-group.label>
                                        @lang('admin::app.leads.index.kanban.stages.lost-reason')
                                    </x-admin::form.control-group.label>

                                    <x-admin::form.control-group.control
                                        type="textarea"
                                        name="lost_reason"
                                    />
                                </x-admin::form.control-group>
                            </template>

                            <!-- Closed At -->
                            <x-admin::form.control-group>
                                <x-admin::form.control-group.label>
                                    @lang('admin::app.leads.index.kanban.stages.closed-at')
                                </x-admin::form.control-group.label>

                                <x-admin::form.control-group.control
                                    type="datetime"
                                    name="closed_at"
                                    :label="trans('admin::app.leads.index.kanban.stages.closed-at')"
                                />

                                <x-admin::form.control-group.error control-name="closed_at"/>
                            </x-admin::form.control-group>
                        </x-slot>

                        <!-- Footer -->
                        <x-slot:footer>
                            <x-admin::button
                                class="primary-button"
                                :title="trans('admin::app.leads.index.kanban.stages.save-btn')"
                                ::loading="finalized.updating"
                                ::disabled="finalized.updating"
                            />
                        </x-slot>
                    </x-admin::modal>
                </form>
            </x-admin::form>
        </template>
    </script>

    <script type="module">
        app.component('v-leads-kanban', {
            template: '#v-leads-kanban-template',

            data() {
                return {
                    available: {
                        columns: @json($columns),
                    },

                    applied: {
                        filters: {
                            columns: [],
                        }
                    },

                    finalized: {
                        lead: null,
                        stage: null,
                        updating: false,
                    },

                    stages: @json($pipeline->stages->toArray()),

                    stageLeads: {},

                    isLoading: true,

                    isLoadingMore: false,

                    cardFields: {
                        contactPerson: true,
                        rottenDays: true,
                        assignedUser: true,
                        leadValue: true,
                        source: true,
                        type: true,
                        tags: true,
                    },

                    tagTextColor: {
                        '#FEE2E2': '#DC2626',
                        '#FFEDD5': '#EA580C',
                        '#FEF3C7': '#D97706',
                        '#FEF9C3': '#CA8A04',
                        '#ECFCCB': '#65A30D',
                        '#DCFCE7': '#16A34A',
                    },
                };
            },

            computed: {
                // header strip: lead count + open / won / lost value
                boardStats() {
                    let t = { leads: 0, open: 0, won: 0, lost: 0 };

                    for (let stage of Object.values(this.stageLeads)) {
                        const v = parseFloat(stage.lead_value) || 0;

                        t.leads += stage.leads?.meta?.total || 0;

                        if (stage.code === 'won') t.won += v;
                        else if (stage.code === 'lost') t.lost += v;
                        else t.open += v;
                    }

                    return t;
                },

                /**
                 * Computes the total amount of leads across all stages.
                 *
                 * @return {number} The total amount of leads.
                 */
                totalStagesAmount() {
                    let totalAmount = 0;

                    for (let [key, stage] of Object.entries(this.stageLeads)) {
                        totalAmount += parseFloat(stage.lead_value);
                    }

                    return totalAmount;
                }
            },

            mounted () {
                this.boot();

                this.$emitter.on('reload-datagrids', () => {
                    this.get()
                        .then(response => {
                            for (let [sortOrder, data] of Object.entries(response.data)) {
                                this.stageLeads[sortOrder] = data;
                            }
                        });
                });
            },

            methods: {
                // stage colour: fixed for the stock stages, palette for custom ones
                stageColor(stage, i) {
                    const byCode = { 'new': '#3B82F6', 'follow-up': '#06B6D4', 'prospect': '#F59E0B', 'negotiation': '#F97316', 'won': '#22C55E', 'lost': '#EF4444' };

                    return byCode[stage.code] || ['#3B82F6', '#06B6D4', '#F59E0B', '#F97316', '#14B8A6', '#64748B'][i % 6];
                },

                // share of the board value, 0 when the board is empty
                stageShare(stage) {
                    const total = this.totalStagesAmount;

                    return total > 0 ? Math.round((parseFloat(stage.lead_value) || 0) / total * 100) : 0;
                },

                rottenLabel(days) {
                    return "@lang('admin::app.leads.index.kanban.rotten-days', ['days' => 'replaceDays'])".replace('replaceDays', days);
                },

                shortDate(v) {
                    const d = new Date(v);

                    return isNaN(d) ? v : d.toLocaleDateString(undefined, { day: 'numeric', month: 'short', year: 'numeric' });
                },

                // close date passed and the lead is still open
                isLate(lead) {
                    if (! lead.expected_close_date || ['won', 'lost'].includes(lead.stage?.code)) return false;

                    return new Date(lead.expected_close_date) < new Date(new Date().toDateString());
                },

                /**
                 * Initialization: This function checks for any previously saved filters in local storage and applies them as needed.
                 *
                 * @returns {void}
                 */
                boot() {
                    this.cardFields = this.getCardFields();

                    let kanbans = this.getKanbans();

                    if (kanbans?.length) {
                        const currentKanban = kanbans.find(({ src }) => src === this.src);

                        if (currentKanban) {
                            this.applied.filters = currentKanban.applied.filters;

                            this.get()
                                .then(response => {
                                    for (let [sortOrder, data] of Object.entries(response.data)) {
                                        this.stageLeads[sortOrder] = data;
                                    }
                                });

                            return;
                        }
                    }

                    this.get()
                        .then(response => {
                            for (let [sortOrder, data] of Object.entries(response.data)) {
                                this.stageLeads[sortOrder] = data;
                            }
                        });
                },

                /**
                 * Fetches the leads based on the applied filters.
                 *
                 * @param {object} requestedParams - The requested parameters.
                 * @returns {Promise} The promise object representing the request.
                 */
                get(requestedParams = {}) {
                    let params = {
                        search: '',
                        searchFields: '',
                        pipeline_id: "{{ request('pipeline_id') }}",
                        limit: 10,
                    };

                    this.applied.filters.columns.forEach((column) => {
                        if (column.index === 'all') {
                            if (! column.value.length) {
                                return;
                            }

                            params['search'] += `title:${column.value.join(',')};`;
                            params['searchFields'] += `title:like;`;

                            return;
                        }

                        /**
                         * Date range filters are sent as a dedicated parameter, not through the search
                         * string, so the server can resolve them the same way the datagrid does. A quick
                         * filter, such as `last_month`, is applied as a plain string, whereas a custom
                         * range is applied as a `[[from, to]]` pair.
                         */
                        if (column.type === 'date' || column.type === 'datetime') {
                            if (column.value.length) {
                                params[column.index] = column.value;
                            }

                            return;
                        }

                        /**
                         * If the column is a searchable dropdown, then we need to append the column value
                         * with the column label. Otherwise, we can directly append the column value.
                         */
                        params['search'] += column.filterable_type === 'searchable_dropdown'
                            ? `${column.index}:${column.value.map(option => option.value).join(',')};`
                            : `${column.index}:${column.value.join(',')};`;

                        params['searchFields'] += `${column.index}:${column.search_field};`;
                    });

                    return this.$axios
                        .get("{{ route('admin.leads.get') }}", {
                            params: {
                                ...params,

                                ...requestedParams,
                            }
                        })
                        .then(response => {
                            this.isLoading = false;

                            this.updateKanbans();

                            return response;
                        })
                        .catch(error => {
                            console.log(error)
                        });
                },

                /**
                 * Filters the leads based on the applied filters.
                 *
                 * @param {object} filters - The filters to be applied.
                 * @returns {void}
                 */
                filter(filters) {
                    this.applied.filters.columns = [
                        ...(this.applied.filters.columns.filter((column) => column.index === 'all')),
                        ...filters.columns,
                    ];

                    this.get()
                        .then(response => {
                            for (let [sortOrder, data] of Object.entries(response.data)) {
                                this.stageLeads[sortOrder] = data;
                            }
                        });
                },

                /**
                 * Searches the leads based on the applied filters.
                 *
                 * @param {object} filters - The filters to be applied.
                 * @returns {void}
                 */
                search(filters) {
                    this.applied.filters.columns = [
                        ...(this.applied.filters.columns.filter((column) => column.index !== 'all')),
                        ...filters.columns,
                    ];

                    this.get()
                        .then(response => {
                            for (let [sortOrder, data] of Object.entries(response.data)) {
                                this.stageLeads[sortOrder] = data;
                            }
                        });
                },

                /**
                 * Appends the leads to the stage.
                 *
                 * @param {object} params - The parameters to be appended.
                 * @returns {Promise}
                 */
                append(params) {
                    return this.get(params)
                        .then(response => {
                            for (let [sortOrder, data] of Object.entries(response.data)) {
                                if (! this.stageLeads[sortOrder]) {
                                    this.stageLeads[sortOrder] = data;
                                } else {
                                    this.stageLeads[sortOrder].leads.data = this.stageLeads[sortOrder].leads.data.concat(data.leads.data);

                                    this.stageLeads[sortOrder].leads.meta = data.leads.meta;
                                }
                            }
                        });
                },

                /**
                 * Updates the stage with the latest lead data.
                 *
                 * @param {object} stage - The stage object.
                 * @param {object} event - The event object.
                 * @returns {void}
                 */
                handleUpdate(stage, event) {
                    if (event.moved) {
                        return;
                    }

                    if (
                        (stage.code === "won" || stage.code === "lost")
                        && event.added
                        && event.added.element
                    ) {
                        this.finalized.lead = event.added.element;

                        this.finalized.stage = stage;

                        this.toggleStageUpdateModal();

                        return;
                    }

                    if (event.removed) {
                        return;
                    }

                    this.updateStage("{{ route('admin.leads.stage.update', '__LEAD_ID__') }}".replace('__LEAD_ID__', event.added.element.id), {
                        'lead_pipeline_stage_id': stage.id
                    })
                        .then(response => {
                            this.get()
                                .then(response => {
                                    for (let [sortOrder, data] of Object.entries(response.data)) {
                                        this.stageLeads[sortOrder] = data;
                                    }
                                });

                            this.$emitter.emit('add-flash', { type: 'success', message: response.data.message });
                        })
                        .catch(error => {
                            this.get()
                                .then(response => {
                                    for (let [sortOrder, data] of Object.entries(response.data)) {
                                        this.stageLeads[sortOrder] = data;
                                    }
                                });

                            this.$emitter.emit('add-flash', { type: 'error', message: error.response.data.message });
                        });
                },

                /**
                 * Updates the stage with the latest lead data.
                 *
                 * @param {string} url - The URL to update the stage.
                 * @param {object} params - The parameters to be updated.
                 *
                 * @returns {Promise} The promise object representing the request.
                 */
                updateStage(url, params) {
                    return this.$axios.put(url, params);
                },

                handleFormSubmit(params) {
                    this.finalized.updating = true;

                    this.updateStage("{{ route('admin.leads.stage.update', '__LEAD_ID__') }}".replace('__LEAD_ID__', this.finalized.lead.id), {
                        ...params,
                        lead_pipeline_stage_id: this.finalized.stage.id,
                    })
                        .then(response => {
                            this.toggleStageUpdateModal();

                            this.resetFinalized();

                            this.get()
                                .then(response => {
                                    for (let [sortOrder, data] of Object.entries(response.data)) {
                                        this.stageLeads[sortOrder] = data;
                                    }
                                });

                            this.$emitter.emit('add-flash', { type: 'success', message: response.data.message });
                        })
                        .catch(error => {
                            this.$emitter.emit('add-flash', { type: 'error', message: error.response.data.message });
                        }).finally(() => {
                            this.finalized.updating = false;
                        });
                },

                /**
                 * Resets the finalized lead and stage data.
                 *
                 * @returns {void}
                 */
                resetFinalized() {
                    this.finalized = {
                        lead: null,
                        stage: null,
                        updating: false,
                    };
                },

                /**
                 * Handles the close event of the modal.
                 *
                 * @returns {void}
                 */
                handleCloseModal(state) {
                    if (state.isActive) {
                        return;
                    }

                    this.resetFinalized();

                    this.get()
                        .then(response => {
                            for (let [sortOrder, data] of Object.entries(response.data)) {
                                this.stageLeads[sortOrder] = data;
                            }
                        });
                },

                /**
                 * Toggles the stage update modal.
                 *
                 * @returns {void}
                 */
                toggleStageUpdateModal() {
                    this.$refs.stageUpdateModal.toggle();
                },

                /**
                 * Handles the scroll event on the stage leads.
                 *
                 * @param {object} stage - The stage object.
                 * @param {object} event - The scroll event.
                 * @returns {void}
                 */
                handleScroll(stage, event) {
                    const bottom = event.target.scrollHeight - event.target.scrollTop - event.target.clientHeight <= 5;

                    if (! bottom) {
                        return;
                    }

                    if (this.isLoadingMore) {
                        return;
                    }

                    if (this.stageLeads[stage.sort_order].leads.meta.current_page == this.stageLeads[stage.sort_order].leads.meta.last_page) {
                        return;
                    }

                    this.isLoadingMore = true;

                    this.append({
                        pipeline_stage_id: stage.id,
                        pipeline_id: stage.lead_pipeline_id,
                        page: this.stageLeads[stage.sort_order].leads.meta.current_page + 1,
                        limit: 10,
                    }).finally(() => {
                        this.isLoadingMore = false;
                    });
                },

                //=======================================================================================
                // Support for previous applied values in kanban's. All code is based on local storage.
                //=======================================================================================

                /**
                 * Updates the kanban's stored in local storage with the latest data.
                 *
                 * @returns {void}
                 */
                updateKanbans() {
                    let kanbans = this.getKanbans();

                    if (kanbans?.length) {
                        const currentKanban = kanbans.find(({ src }) => src === this.src);

                        if (currentKanban) {
                            kanbans = kanbans.map(kanban => {
                                if (kanban.src === this.src) {
                                    return {
                                        ...kanban,
                                        requestCount: ++kanban.requestCount,
                                        available: this.available,
                                        applied: this.applied,
                                    };
                                }

                                return kanban;
                            });
                        } else {
                            kanbans.push(this.getKanbanInitialProperties());
                        }
                    } else {
                        kanbans = [this.getKanbanInitialProperties()];
                    }

                    this.setKanbans(kanbans);
                },

                /**
                 * Returns the initial properties for a kanban.
                 *
                 * @returns {object} Initial properties for a kanban.
                 */
                getKanbanInitialProperties() {
                    return {
                        src: this.src,
                        requestCount: 0,
                        available: this.available,
                        applied: this.applied,
                    };
                },

                /**
                 * Returns the storage key for kanban's in local storage.
                 *
                 * @returns {string} Storage key for kanban's.
                 */
                getKanbansStorageKey() {
                    return 'kanbans';
                },

                /**
                 * Retrieves the kanban's stored in local storage.
                 *
                 * @returns {Array} Kanban's stored in local storage.
                 */
                getKanbans() {
                    let kanbans = localStorage.getItem(
                        this.getKanbansStorageKey()
                    );

                    return JSON.parse(kanbans) ?? [];
                },

                /**
                 * Sets the kanban's in local storage.
                 *
                 * @param {Array} kanbans - Kanban's to be stored in local storage.
                 * @returns {void}
                 */
                setKanbans(kanbans) {
                    localStorage.setItem(
                        this.getKanbansStorageKey(),
                        JSON.stringify(kanbans)
                    );
                },

                //=======================================================================================
                // Support for the customizable lead card fields. All code is based on local storage.
                //=======================================================================================

                /**
                 * Returns the storage key for the lead card field's visibility in local storage.
                 *
                 * @returns {string} Storage key for the lead card field's visibility.
                 */
                getCardFieldsStorageKey() {
                    return 'lead_kanban_card_fields';
                },

                /**
                 * Retrieves the lead card field's visibility stored in local storage, merged with the defaults.
                 *
                 * @returns {object} Lead card field's visibility.
                 */
                getCardFields() {
                    let storedCardFields = JSON.parse(
                        localStorage.getItem(this.getCardFieldsStorageKey())
                    );

                    return {
                        ...this.cardFields,
                        ...(storedCardFields ?? {}),
                    };
                },

                /**
                 * Updates the lead card field's visibility and stores it in local storage.
                 *
                 * @param {object} fields - Lead card field's visibility.
                 * @returns {void}
                 */
                updateCardFields(fields) {
                    this.cardFields = fields;

                    localStorage.setItem(
                        this.getCardFieldsStorageKey(),
                        JSON.stringify(fields)
                    );
                },
            }
        });
    </script>
@endPushOnce
