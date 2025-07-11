<template>
  <div>
    <div class="main-card mb-2 card">
        <div class="grid-menu grid-menu-2col overflow-hidden">
          <VueElementLoading
          :active="loading"
          spinner="line-scale"
          color="var(--primary)"
          />
            <div class="no-gutters row">
              <div class="col-sm-6">
                <div class="widget-chart widget-chart-hover">
                  <div class="widget-head">Primary School</div>
                <DoughNut :labels="this.doughNutPrimary.labels" :datasets="this.doughNutPrimary.datasets" :key="chatComponentKey"/>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="widget-chart widget-chart-hover">
                  <div class="widget-head">Junior School</div>
                  <DoughNut :labels="this.doughNutJunior.labels" :datasets="this.doughNutJunior.datasets" :key="chatComponentKey"/>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="widget-chart widget-chart-hover">
                  <div class="widget-head">Senior School</div>
                  <DoughNut :labels="this.doughNutSenior.labels" :datasets="this.doughNutSenior.datasets" :key="chatComponentKey"/>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="widget-chart widget-chart-hover">
                  <div class="widget-head">Combine School</div>
                  <DoughNut :labels="this.doughNutCombine.labels" :datasets="this.doughNutCombine.datasets" :key="chatComponentKey"/>
                </div>
              </div>
            </div>
        </div>
    </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import DoughNut from "../../Charts/Doughnut";
export default {
  components: {
    VueElementLoading,
    DoughNut
  },
  data: () => ({
    chatComponentKey: 0,
    analytics_data:{},
    school_analytics_data:{},
    data: {
      TOTAL_SCHOOL: 0,
      TOTAL_PRIMARY: 0,
      TOTAL_SECONDARY: 0,
      TOTAL_COMBINED: 0,
      TOTAL_COMBINED_MALE:0,
      TOTAL_COMBINED_FEMALE:0,
      STUDENT_JUNIOR: 0,
      STUDENT_SENIOR: 0,
      STUDENT_COMBINED: 0,
      STUDENT_JUNIOR_MALE: 0,
      STUDENT_JUNIOR_FEMALE: 0,
      STUDENT_SENIOR_MALE: 0,
      STUDENT_SENIOR_FEMALE: 0,
      STUDENT_COMBINED_MALE: 0,
      STUDENT_COMBINED_FEMALE: 0,
      
      total_school:0,
      total_junior:0,
      total_senior:0,
      total_combined:0,
    },
    loading: false,

    doughNutPrimary:{
      labels: ['Student', 'Teachers'],
      datasets: [{
        data: [0, 0],
        backgroundColor: [
          '#8dace7',
          '#ef869e'
        ],
        hoverBackgroundColor: [
          '#7097e1',
          '#eb6886'
        ]
      }]
    },

    doughNutJunior:{
      labels: ['Student', 'Teachers'],
      datasets: [{
        data: [0, 0],
        backgroundColor: [
          '#8dace7',
          '#ef869e'
        ],
        hoverBackgroundColor: [
          '#7097e1',
          '#eb6886'
        ]
      }]
    },
    doughNutSenior:{
      labels: ['Student', 'Teachers'],
      datasets: [{
        data: [0, 0],
        backgroundColor: [
          '#8dace7',
          '#ef869e'
        ],
        hoverBackgroundColor: [
          '#7097e1',
          '#eb6886'
        ]
      }]
    },
    doughNutCombine:{
      labels: ['Student', 'Teachers'],
      datasets: [{
        data: [0, 0],
        backgroundColor: [
          '#8dace7',
          '#ef869e'
        ],
        hoverBackgroundColor: [
          '#7097e1',
          '#eb6886'
        ]
      }]
    }
  }),

  methods: {
    getTeacherAnalyticsData(){
      this.loading = true;
      axios
        .post(route("core.users.teachers.analytics"))
        .then((res) => {
          // DoughNut Chart dataset 
          this.doughNutPrimary.datasets[0].data[1] = res.data.data.total_primary
          this.doughNutJunior.datasets[0].data[1] = res.data.data.total_junior
          this.doughNutSenior.datasets[0].data[1] = res.data.data.total_senior
          this.doughNutCombine.datasets[0].data[1] = res.data.data.total_combine
          // console.log(this.doughNutPrimary);
        })
        .catch((err) => {
          
        })
        .finally(() => {
          this.loading = false;
          this.chatComponentKey += 1;
        });
    },
    getStudentAnalyticData() {
      this.loading = true;
      axios
        .get(route("core.users.students.analytics"))
        .then((res) => {
          
          this.analytics_data = res.data.data;
          this.data.TOTAL_COMBINED = this.analytics_data.total_combine
          this.data.TOTAL_COMBINED_MALE = this.analytics_data.total_combine_male
          this.data.TOTAL_COMBINED_FEMALE = this.analytics_data.total_combine_female


          this.data.STUDENT_JUNIOR = this.analytics_data.total_junior
          this.data.STUDENT_JUNIOR_MALE = this.analytics_data.total_junior_male
          this.data.STUDENT_JUNIOR_FEMALE = this.analytics_data.total_junior_female

          
          this.data.STUDENT_SENIOR = this.analytics_data.total_senior
          this.data.STUDENT_SENIOR_FEMALE = this.analytics_data.total_senior_female
          this.data.STUDENT_SENIOR_MALE = this.analytics_data.total_senior_male

           this.data.STUDENT_PRIMARY = this.analytics_data.total_primary
          this.data.STUDENT_PRIMARY_FEMALE = this.analytics_data.total_primary_female
          this.data.STUDENT_PRIMARY_MALE = this.analytics_data.total_primary_male

          // DoughNut Chart dataset 
          this.doughNutPrimary.datasets[0].data[0] = this.analytics_data.total_primary
          this.doughNutJunior.datasets[0].data[0] = this.analytics_data.total_junior
          this.doughNutSenior.datasets[0].data[0] = this.analytics_data.total_senior
          this.doughNutCombine.datasets[0].data[0] = this.analytics_data.total_combine
        })
        .catch((err) => {
          
        })
        .finally(() => {
          this.loading = false;
          this.chatComponentKey += 1;
        });
    },
    getSchAnalyticData() {
      this.loading1 = true;
      axios
        .post(route("core.structure.school.analytics"))
        .then((res) => {
          if(res.data.status){
            this.school_analytics_data = res.data.data;
            this.data.total_school = this.school_analytics_data.total_school
            this.data.total_primary = this.school_analytics_data.total_primary
            this.data.total_junior = this.school_analytics_data.total_junior
            this.data.total_primary = this.school_analytics_data.total_primary
            this.data.total_senior = this.school_analytics_data.total_senior
            this.data.total_combined = this.school_analytics_data.total_combine
          }
        })
        .catch((err) => {
        
        })
        .finally(() => {
          this.loading = false;
        });
    },
  },
  mounted() {
    this.getStudentAnalyticData();
    this.getTeacherAnalyticsData();
    this.getSchAnalyticData();
  },
};
</script>

<style>
  .widget-chart{
    padding: 1rem !important;
  }
</style>