<template>
    <transition name="fade" mode="out-in">
        <div>
            <div class="row">

                <div class="col-md-3 mb-3">
                    <div class="card-shadow-danger mb-3 widget-chart text-left card">
                        <div class="widget-content p-0 w-100">
                            <div class="widget-content-outer">
                                <div class="widget-content-left">
                                    <div class="text-dark text-left fsize-2">
                                        Centres
                                    </div>
                                </div>
                                <div class="text-dark mb-1 fsize-2">
                                    <b>{{ centre_overview?.total_centers }}</b>
                                </div>
                                <div v-for="(sub, ind) in centre_overview?.data" :key="ind">
                                    <span class="text-dark text-sm d-block fsize-1">{{ sub.center_type_name }}: ({{
                                        sub.total_centers
                                    }})</span>
                                    <div class="widget-content-wrapper">
                                        <div class="widget-content-left w-100">
                                            <div class="progress-bar-xs progress">
                                                <div class="progress-bar bg-alternate" role="progressbar"
                                                    :aria-valuenow="sub.percentage + '%'" aria-valuemin="0"
                                                    aria-valuemax="100" :style="'width:' + sub.percentage + '%'"></div>
                                            </div>
                                        </div>
                                        <div class="widget-content-left pl-2 fsize-1">
                                            <span class="text-success text-sm">{{ sub.percentage }}%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card-shadow-danger mb-3 widget-chart text-left card">
                        <div class="widget-content p-0 w-100">
                            <div class="widget-content-outer">
                                <div class="widget-content-left">
                                    <div class="text-dark text-left fsize-2">
                                        Enrollment
                                    </div>
                                </div>
                                <div class="text-dark mb-1 fsize-2">
                                    <b>{{ enrollment_overview?.total_enrollment }}</b>
                                </div>
                                <div v-for="(sub, ind) in enrollment_overview?.data" :key="ind">
                                    <span class="text-dark text-sm d-block fsize-1">{{ sub.center_type_name }}: ({{
                                        sub.enrolled_count
                                    }})</span>
                                    <div class="widget-content-wrapper">
                                        <div class="widget-content-left w-100">
                                            <div class="progress-bar-xs progress">
                                                <div class="progress-bar bg-alternate" role="progressbar"
                                                    :aria-valuenow="sub.enrollment_percentage + '%'" aria-valuemin="0"
                                                    aria-valuemax="100"
                                                    :style="'width:' + sub.enrollment_percentage + '%'"></div>
                                            </div>
                                        </div>
                                        <div class="widget-content-left pl-2 fsize-1">
                                            <span class="text-success text-sm">{{ sub.enrollment_percentage }}%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card-shadow-danger mb-3 widget-chart text-left card">
                        <div class="widget-content p-0 w-100">
                            <div class="widget-content-outer">
                                <div class="widget-content-left">
                                    <div class="text-dark text-left fsize-2">
                                        Graduated
                                    </div>
                                </div>
                                <div class="text-dark mb-1 fsize-2">
                                    <b>{{ graduated_overview?.total_graduated }}</b>
                                </div>
                                <div v-for="(sub, ind) in graduated_overview?.data" :key="ind">
                                    <span class="text-dark text-sm d-block fsize-1">{{ sub.center_type_name }}: ({{
                                        sub.graduated_count
                                    }})</span>
                                    <div class="widget-content-wrapper">
                                        <div class="widget-content-left w-100">
                                            <div class="progress-bar-xs progress">
                                                <div class="progress-bar bg-alternate" role="progressbar"
                                                    :aria-valuenow="sub.graduation_percentage + '%'" aria-valuemin="0"
                                                    aria-valuemax="100"
                                                    :style="'width:' + sub.graduation_percentage + '%'"></div>
                                            </div>
                                        </div>
                                        <div class="widget-content-left pl-2 fsize-1">
                                            <span class="text-success text-sm">{{ sub.graduation_percentage }}%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card-shadow-danger mb-3 widget-chart text-left card">
                        <div class="widget-content p-0 w-100">
                            <div class="widget-content-outer">
                                <div class="widget-content-left">
                                    <div class="text-dark text-left fsize-2">
                                        Facilitators
                                    </div>
                                </div>
                                <div class="text-dark mb-1 fsize-2">
                                    <b>{{ facilitator_overview?.total_facilitators }}</b>
                                </div>
                                <div v-for="(sub, ind) in facilitator_overview?.data" :key="ind">
                                    <span class="text-dark text-sm d-block fsize-1">{{ sub.center_type_name }}: ({{
                                        sub.facilitator_count
                                    }})</span>
                                    <div class="widget-content-wrapper">
                                        <div class="widget-content-left w-100">
                                            <div class="progress-bar-xs progress">
                                                <div class="progress-bar bg-alternate" role="progressbar"
                                                    :aria-valuenow="sub.facilitator_percentage + '%'" aria-valuemin="0"
                                                    aria-valuemax="100"
                                                    :style="'width:' + sub.facilitator_percentage + '%'"></div>
                                            </div>
                                        </div>
                                        <div class="widget-content-left pl-2 fsize-1">
                                            <span class="text-success text-sm">{{ sub.facilitator_percentage }}%</span>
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
        centre_overview: {},
        enrollment_overview: {},
        graduated_overview: {},
        facilitator_overview: {},
    }),

    methods: {
        getAnalyticData() {
            this.loading = true;
            axios
                .post(route("ame.analytics.distribution_analysis.overview"))
                .then((res) => {
                    this.centre_overview = res?.data?.data?.center_overview
                    this.enrollment_overview = res?.data?.data?.enrolment_overview
                    this.graduated_overview = res?.data?.data?.graduated_overview
                    this.facilitator_overview = res?.data?.data?.facilitator_overview
                })
                .catch((err) => { })
                .finally(() => {
                    this.loading = false;
                });

        },
    },
    mounted() {
        this.getAnalyticData()
    },
};
</script>
<style>
.widget-chart {
    padding: 1em !important;
    font-size: large;
}
</style>
