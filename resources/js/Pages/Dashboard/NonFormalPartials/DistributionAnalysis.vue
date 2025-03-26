<template>
    <div class="pt-4">
        <div class="row">
            <div class="col-md-3"></div>
            <div class="col-md-3"></div>
            <div class="col-md-3"></div>
            <div class="col-md-3"></div>
            <div class="col-6">
                <CentreDistributionChart />
            </div>
            <div class="col-6">
                <FacilitatorDistributionChart />
            </div>
            <div class="col-6">
                <EnrolmentGraduationDistributionChart />
            </div>
            <div class="col-6">
                <GraduationByProgramDistributionChart />
            </div>
        </div>
    </div>
</template>
<script>
import VueElementLoading from 'vue-element-loading'
import CentreDistributionChart from "./CentreDistributionChart.vue";
import FacilitatorDistributionChart from "./FacilitatorDistributionChart.vue";
import EnrolmentGraduationDistributionChart from "./EnrolmentGraduationDistributionChart.vue";
import GraduationByProgramDistributionChart from "./GraduationByProgramDistributionChart.vue";




export default {
    components: {
        VueElementLoading,
        CentreDistributionChart,
        FacilitatorDistributionChart,
        GraduationByProgramDistributionChart,
        EnrolmentGraduationDistributionChart



    },
    data() {
        return {
            classTeacher: [],
            subjectTeacher: [],
            clLoading: false,
            stLoading: false,
        }
    },
    mounted() {
        this.getClassTeacher()
        this.getSubjectTeacher()
    },
    methods: {

    },
}
</script>

<style lang="scss" scoped>
.vertical-timeline::before {
    left: 7px !important;
}

.vertical-timeline-element-icon {
    left: 0 !important;
}

.vertical-timeline-element-content {
    margin-left: 28px !important;
}
</style>
