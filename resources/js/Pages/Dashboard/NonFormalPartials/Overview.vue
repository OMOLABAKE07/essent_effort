<template>
    <transition name="fade" mode="out-in">
        <div class="row">
            <div class="col-md-12 mb-2">
                <h3 class="text-dark">Registered Centres in the State</h3>
                <div class="row">
                    <div class="col-md-4" v-for="(ana, idx) in report_analytics" :key="idx">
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
                                                        aria-valuemax="100" :style="'width:' + sub.percentage + '%'">
                                                    </div>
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
            <div class="col-md-12">
                <h3 class="text-dark">Enrollment/Completion Rate Across Centres</h3>
                <div class="row">
                    <div class="col-md-4" v-for="(ana, idx) in report_analytics2" :key="idx">
                        <div class="card-shadow-danger mb-3 widget-chart text-left card">
                            <div class="widget-content p-0 w-100">
                                <div class="widget-content-outer">
                                    <div class="widget-content-left">
                                        <div class="text-dark text-left fsize-2">
                                            {{ ana.type }}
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
        report_analytics: [
            {
                type: "Literacy Centres",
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
                type: "Vocational Centres",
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
                type: "Religious Centres",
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

        ],
        report_analytics2: [
            {
                type: "Literacy Centres",
                sections: [
                    {
                        name: "Enrolled",
                        TOTAL_STUDENTS: 7350,
                        subcategories: [
                            { name: "Male", count: 3308 },
                            { name: "Female", count: 4043 }
                        ]
                    },
                    {
                        name: "Graduated",
                        TOTAL_STUDENTS: 3475,
                        subcategories: [
                            { name: "Male", count: 1475 },
                            { name: "Female", count: 2000 }
                        ]
                    }
                ]
            },
            {
                type: "Vocational Centres",
                sections: [
                    {
                        name: "Enrolled",
                        TOTAL_STUDENTS: 7350,
                        subcategories: [
                            { name: "Male", count: 3308 },
                            { name: "Female", count: 4043 }
                        ]
                    },
                    {
                        name: "Graduated",
                        TOTAL_STUDENTS: 3475,
                        subcategories: [
                            { name: "Male", count: 1475 },
                            { name: "Female", count: 2000 }
                        ]
                    }
                ]
            },
            {
                type: "Religious Centres",
                sections: [
                    {
                        name: "Enrolled",
                        TOTAL_STUDENTS: 7350,
                        subcategories: [
                            { name: "Male", count: 3308 },
                            { name: "Female", count: 4043 }
                        ]
                    },
                    {
                        name: "Graduated",
                        TOTAL_STUDENTS: 3475,
                        subcategories: [
                            { name: "Male", count: 1475 },
                            { name: "Female", count: 2000 }
                        ]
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
