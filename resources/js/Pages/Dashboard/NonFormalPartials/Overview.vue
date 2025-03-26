<template>

    <transition name="fade" mode="out-in">

        <div class="row">

            <div class="col-md-12 mb-2">
                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />

                <h3 class="text-dark">Registered Centres in the State</h3>
                <div class="row">

                    <div class="col-md-4" v-for="(ana, idx) in report_analytics" :key="idx">
                        <div class="card-shadow-danger mb-3 widget-chart text-left card">
                            <div class="widget-content p-0 w-100">
                                <div class="widget-content-outer">
                                    <div class="widget-content-left">
                                        <div class="text-dark text-left fsize-2">
                                            {{ ana?.center_type_name + " Centres" }}
                                        </div>
                                    </div>
                                    <div class="text-dark mb-1 fsize-2">
                                        <b>{{ ana?.total_centers }}</b>
                                    </div>
                                    <!-- public -->
                                    <div>
                                        <span class="text-dark text-sm d-block fsize-1">Public: ({{ ana.public_count
                                            }})</span>
                                        <div class="widget-content-wrapper">
                                            <div class="widget-content-left w-100">
                                                <div class="progress-bar-xs progress">
                                                    <div class="progress-bar bg-alternate" role="progressbar"
                                                        :aria-valuenow="ana.public_percentage + '%'" aria-valuemin="0"
                                                        aria-valuemax="100"
                                                        :style="'width:' + ana.public_percentage + '%'">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="widget-content-left pl-2 fsize-1">
                                                <span class="text-success text-sm">{{ ana.public_percentage }}%</span>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- private -->
                                    <div>
                                        <span class="text-dark text-sm d-block fsize-1">Private: ({{ ana?.private_count
                                            }})</span>
                                        <div class="widget-content-wrapper">
                                            <div class="widget-content-left w-100">
                                                <div class="progress-bar-xs progress">
                                                    <div class="progress-bar bg-alternate" role="progressbar"
                                                        :aria-valuenow="ana?.private_percentage + '%'" aria-valuemin="0"
                                                        aria-valuemax="100"
                                                        :style="'width:' + ana.private_percentage + '%'">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="widget-content-left pl-2 fsize-1">
                                                <span class="text-success text-sm">{{ ana.private_percentage }}%</span>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- ngo -->
                                    <div>
                                        <span class="text-dark text-sm d-block fsize-1">NGO's: ({{
                                            ana.ngo_count
                                            }})</span>
                                        <div class="widget-content-wrapper">
                                            <div class="widget-content-left w-100">
                                                <div class="progress-bar-xs progress">
                                                    <div class="progress-bar bg-alternate" role="progressbar"
                                                        :aria-valuenow="ana.ngo_percentage + '%'" aria-valuemin="0"
                                                        aria-valuemax="100"
                                                        :style="'width:' + ana.ngo_percentage + '%'">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="widget-content-left pl-2 fsize-1">
                                                <span class="text-success text-sm">{{ ana.ngo_percentage }}%</span>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />

                <h3 class="text-dark">Enrollment/Completion Rate Across Centres</h3>
                <div class="row">
                    <div class="col-md-4" v-for="(ana, idx) in report_analytics2" :key="idx">
                        <div class="card-shadow-danger mb-3 widget-chart text-left card">
                            <div class="widget-content p-0 w-100">
                                <div class="widget-content-outer">
                                    <div class="widget-content-left">
                                        <div class="text-dark text-left fsize-2">
                                            {{ ana.type + " Centres" }}
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <div v-for="(section, idx) in ana.sections" :key="idx" class="p-2"
                                            style="flex: 1;">
                                            <div class="text-dark mb-1 fsize-2">
                                                {{ section.name }}
                                            </div>
                                            <div class="text-dark mb-1 fsize-2">
                                                <b>{{ section.TOTAL_STUDENTS }}</b>
                                            </div>
                                            <div v-for="(sub, ind) in section.subcategories" :key="ind">
                                                <span class="text-dark text-sm d-block fsize-1">
                                                    {{ sub.name }}: ({{ sub.count }})
                                                </span>
                                                <div class="widget-content-wrapper">
                                                    <div class="widget-content-left w-100">
                                                        <div class="progress-bar-xs progress">
                                                            <div class="progress-bar"
                                                                :class="sub.name === 'Male' ? 'bg-success' : 'bg-primary'"
                                                                role="progressbar"
                                                                :aria-valuenow="calculatePacentage(section.TOTAL_STUDENTS, sub.count) + '%'"
                                                                aria-valuemin="0" aria-valuemax="100"
                                                                :style="'width:' + calculatePacentage(section.TOTAL_STUDENTS, sub.count) + '%'">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="widget-content-left pl-2 fsize-1">
                                                        <span class="text-success text-sm">
                                                            {{ calculatePacentage(section.TOTAL_STUDENTS, sub.count) }}%
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </transition>
</template>

<script>
import VueElementLoading from "vue-element-loading";


export default {
    components: {
        VueElementLoading,
    },
    data: () => ({
        report_analytics: [],
        report_analytics2: [],
        loading: false

    }),

    methods: {
        calculatePacentage(total, param) {
            try {
                var tot = Math.floor(Math.round((100 * param) / total));
                return tot || 0;
            } catch (error) {
            }
        },
        stateReportAnalytic() {
            this.loading = true;
            axios
                .post(route("ame.analytics.overview.state_reg_center_analytic"))
                .then((res) => {

                    this.report_analytics = res.data.data
                })
                .catch((err) => { })
                .finally(() => {
                    this.loading = false;
                });

        },
        enrollmentCompletionAnalyticAnalytic() {
            this.loading = true;
            axios
                .post(route("ame.analytics.overview.enrollment_completion_analytic"))
                .then((res) => {
                    this.report_analytics2 = res.data.data
                })
                .catch((err) => { })
                .finally(() => {
                    this.loading = false;
                });

        },
    },
    mounted() {
        this.stateReportAnalytic();
        this.enrollmentCompletionAnalyticAnalytic();
    },
};
</script>
<style>
.widget-chart {
    padding: 1em !important;
    font-size: large;
}
</style>
