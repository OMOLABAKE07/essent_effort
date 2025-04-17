<template>
    <div class="pt-4">
        <div class="row">
            <div class="col-12">
                <SchoolAnalyticsTiles2 />
            </div>
            <div class="col-md-6 col-sm-12">
                <SearchUser />
            </div>
            <div class="col-md-6 col-sm-12">
                <SearchSchool />
            </div>
            <div class="col-lg-12 col-xl-6">
                <SchoolLgaAnalyticsGraph />
            </div>
            <div class="col-lg-12 col-xl-6">
                <LgaStudentGraph />
            </div>
            <div class="col-lg-12 col-xl-6">
                <StudentTeacherRatioGraph />
            </div>
            <div class="col-lg-12 col-xl-6">
                <!-- <StudentTeacherDoughnutGraph /> -->
                <ClassStudentRatio />
            </div>
        </div>
    </div>
</template>
<script>
import VueElementLoading from 'vue-element-loading'
import SchoolAnalyticsTiles2 from "./Partials/SchoolAnalyticsTiles2.vue";
import SearchUser from "./Partials/SearchUser.vue";
import SearchSchool from "./Partials/SearchSchool.vue";
import SchoolLgaAnalyticsGraph from "./Partials/SchoolLgaAnalyticsGraph";
import LgaStudentGraph from "./Partials/LgaStudentGraph";
import ClassStudentRatio from "../Analytics/StateWild/ClassStudentRatio";
import StudentTeacherRatioGraph from "./Partials/StudentTeacherRatioGraph";



export default {
    components: {
        VueElementLoading,
        SchoolAnalyticsTiles2,
        SearchUser,
        SearchSchool,
        SchoolLgaAnalyticsGraph,
        LgaStudentGraph,
        StudentTeacherRatioGraph,
        ClassStudentRatio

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
        getClassTeacher() {
            this.clLoading = true
            axios
                .get(this.route('info.classTeacher'))
                .then((res) => {
                    this.classTeacher = res.data
                    this.clLoading = false
                })
                .catch((err) => {
                    // console.log(err)
                    this.clLoading = false
                })
        },
        getSubjectTeacher() {
            this.stLoading = true
            axios
                .get(this.route('info.subjectTeacher'))
                .then((res) => {
                    this.subjectTeacher = res.data
                    this.stLoading = false
                })
                .catch((err) => {
                    // console.log(err)
                    this.stLoading = false
                })
        },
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
