<template>
    <transition name="fade" mode="out-in">
        <div>
            <div class="row">

                <div class="col-md-3" v-for="(ana, idx) in report_analytics" :key="idx">
                    <div class="card-shadow-danger mb-3 widget-chart text-left card">
                        <div class="widget-content p-0 w-100">
                            <div class="widget-content-outer">
                                <div class="widget-content-left">
                                    <div class="text-dark text-left fsize-2">
                                        {{ ana.type }}
                                    </div>
                                </div>
                                <div class="text-dark mb-1 fsize-2">
                                    <b>{{ ana.TOTAL_STUDENTS }}</b>
                                </div>
                                <div v-for="(sub, ind) in ana?.subcategories" :key="ind">
                                    <span class="text-dark text-sm d-block fsize-1">{{ sub.name }}: ({{ sub.count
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
        report_analytics: [
            {
                type: "Centres",
                TOTAL_STUDENTS: 426,
                subcategories: [
                    {
                        name: "Literacy",
                        count: 125,
                        percentage: 29
                    },
                    {
                        name: "Vocational",
                        count: 93,
                        percentage: 22
                    },
                    {
                        name: "Religious",
                        count: 93,
                        percentage: 48
                    }
                ]
            },
            {
                type: "Enrollment",
                TOTAL_STUDENTS: 426,
                subcategories: [
                    {
                        name: "Literacy",
                        count: 125,
                        percentage: 29
                    },
                    {
                        name: "Vocational",
                        count: 93,
                        percentage: 22
                    },
                    {
                        name: "Religious",
                        count: 93,
                        percentage: 48
                    }
                ]
            },
            {
                type: "Graduated",
                TOTAL_STUDENTS: 426,
                subcategories: [
                    {
                        name: "Literacy",
                        count: 125,
                        percentage: 29
                    },
                    {
                        name: "Vocational",
                        count: 93,
                        percentage: 22
                    },
                    {
                        name: "Religious",
                        count: 93,
                        percentage: 48
                    }
                ]
            },
            {
                type: "Facilitators",
                TOTAL_STUDENTS: 426,
                subcategories: [
                    {
                        name: "Literacy",
                        count: 125,
                        percentage: 29
                    },
                    {
                        name: "Vocational",
                        count: 93,
                        percentage: 22
                    },
                    {
                        name: "Religious",
                        count: 93,
                        percentage: 48
                    }
                ]
            },

        ]
    }),

    methods: {
        calculatePacentage(total, param) {
            try {
                var tot = Math.floor(Math.round((100 * param) / total));
                return tot;
            } catch (error) {
                // console.log(error);
            }
        }
    },
    mounted() {
    },
};
</script>
<style>
.widget-chart {
    padding: 1em !important;
    font-size: large;
}
</style>
