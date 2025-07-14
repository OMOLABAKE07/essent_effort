<template>
  <transition name="fade" mode="out-in">
    <div>
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

      <!-- <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('result')">Result</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page">Summary Sheet </li>
        </ol>
        </nav> -->
        <div class="main-card mb-4 mt-4 card" >
          <div class="card-header">
            <i class="header-icon pe-7s-graph1 icon-gradient bg-plum-plate"></i>Summary Sheet
          </div>
          <div class="card-body">

            <!--========================================CONTAINER STARTS=============================================-->
            <div class="container">
                <div class="card">
                        <!--=========================HEADER SECTION STARTS====================================-->
                    <div class="col-md-12 mt-2" >
                        <!-- <h5 class="text-center pt-3">MINISTRY OF EDUCATION, SCIENCE AND TECHNOLOGY, ABEOKUTA.</h5><br>
                        <h5 class="text-center">DEPARTMENT OF PLANNING, RESEARCH & STATISTICS.</h5> -->
                        <span style="font-size: 1.25rem !important">SUMMARY SHEET ON GRADE DISTRIBUTIONS.</span>
                      <button
                        type="button"
                        @click="downloadExcel"
                        v-if="return_to_backend.resTotal && return_to_backend.resTotal.length"
                        class="btn btn-success float-right mb-2"
                      >
                        Export to Excel
                      </button>
                    </div>
                        <!--=========================HEADER SECTION ENDS====================================-->

                        <!--=========================BODY SECTION STARTS====================================-->
                    <div class="card-body shadow">
                      <div class="row">
                        <div class="col-12">
                            <print-header />
                        </div>
                      </div><br>
                        <div class="row mb-3">
                            <div class="col-md-3 mb-3" v-if="this.$page.props.auth.user.user_type_id == 1">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">LGA</span>
                                    </div>
                                    <select
                                    class="form-control custom-select"
                                    v-model="filters.lga"
                                    @change="
                                        getSchools
                                    "
                                    >
                                    <option value="">-- choose one --</option>
                                    <option
                                        v-for="(lg, index) in localGovt"
                                        :key="index"
                                        :value="lg.id"
                                    >
                                        {{ lg.lganame }}
                                    </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3" v-if="this.$page.props.auth.user.user_type_id == 1">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Category</span>
                                    </div>
                                    <select
                                    class="form-control custom-select"
                                    v-model="filters.school_category"
                                    @change="
                                        getSchools
                                    "
                                    >
                                    <option value="">-- choose one --</option>
                                    <option value="public">Public</option>
                                    <option value="private">Private</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3" v-if="this.$page.props.auth.user.user_type_id == 1">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                    <span class="input-group-text">School Type</span>
                                    </div>
                                    <select
                                    class="form-control custom-select"
                                    v-model="filters.school_type"
                                    @change="
                                        getSchools
                                    "
                                    >
                                    <option value="">-- choose type --</option>
                                    <option
                                        v-for="(typ, index) in school_type"
                                        :key="index"
                                        :value="typ.id"
                                    >
                                        {{ typ.type }}
                                    </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3" v-if="this.$page.props.auth.user.user_type_id == 1">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" v-if="getSchoolLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                                        <span class="input-group-text" v-else>School</span>
                                    </div>
                                    <select
                                    class="form-control custom-select"
                                    v-model="filters.school_id"
                                    @change="getClasses"
                                    >
                                    <option value="">-- choose School --</option>
                                    <option
                                        v-for="(sch, index) in schools"
                                        :key="index"
                                        :value="sch.id"
                                    >
                                        {{ sch.school_name }}
                                    </option>
                                    </select>
                                </div>
                            </div>
                              <div class="col-md-3 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                    <span class="input-group-text">Session Term</span>
                                    </div>
                                    <select
                                    class="form-control custom-select"
                                    v-model="filters.session_term_id"
                                    >
                                    <option value="">--select--</option>
                                    <option v-for="item in session_term" :key="item.id" :value="item.id">{{ item.session_name }} {{ item.term_name }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 col-12 mb-2">
                                <div class="input-group">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text" v-if="getClassesLoading">
                                        <i class="fa fa-spinner fa-spin fa-1x"></i>
                                    </span>
                                    <span class="input-group-text" v-else>CLASS</span>
                                  </div>
                                    <select class="custom-select form-control" v-model="filters.classID">
                                      <option value=""> --Select Class--</option>
                                      <option :value="cl.classes_id" v-for="cl in classes" :key="cl.id"> {{cl.class_name}} </option>
                                    </select>
                                  </div>
                            </div>
                            <div class="col-md-3"
                                v-if="(filters.lga && filters.school_category && filters.school_type && filters.classID) ||
                                    (filters.lga && filters.school_category && filters.school_type && filters.school_id && filters.classID) ||
                                    (filters.school_category && filters.school_type && filters.classID) ||
                                    (schoolId && filters.classID)"
                            >
                                <button class="btn btn-success px-5" @click="getSubjects(); getGrades()">
                                    <span v-if="loading"><i class="fa fa-spinner fa-spin fa-1x mr-2"></i> FECTCHING...</span>
                                    <span v-else>FETCH</span>
                                </button>
                            </div>
                        </div>
                        <!--=========================TABLE STARTS====================================-->
                        <div class="container-fluid" style="overflow-x: scroll !important;">
                            <div id="table-container table-responsive-sm" style=" min-width:2000px !important; ">
                                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                                <div id="big" class="flex-container mt-5" v-if="Object.keys(summary).length > 0">
                                    <div class="left">
                                        <table class="table1 table-bordered text-center align-top " style="font-weight:bold; height:200px; padding: 0px;">
                                            <thead>
                                                <tr>
                                                    <th class="resp" width="100px" height="317px"><p>GRADE</p></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="gr in grades" :key="gr.id">
                                                    <th class="" height="49px;">{{gr.grade}} ({{gr.min_score}} - {{gr.max_score}}) </th>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div v-if="Object.keys(summary).length > 0" class="right" >
                                        <table class="table1 pt-2 table-bordered align-top " style="font-weight:bold;  height:50px; padding: 0px; cursor: pointer" v-for="(sum ,i) in summary" :key="i"
                                            @click="breakdown(i)">
                                            <thead class="">
                                                <tr  height="317px">
                                                    <th width="40px" ><p class="tilt pr-3"> {{i}} </p></th>
                                                </tr>
                                            </thead>
                                            <tbody v-for="(s ,k) in sum" :key="k">
                                                <tr  class="text-center"  height="49px">

                                                    <td @click="getGradeIndex(k)"> {{s}} </td>

                                                </tr>
                                            </tbody>

                                        </table>
                                    </div>
                                </div>

                                <div id="big" class="flex-container" v-if="Object.keys(summary).length > 0">
                                    <div class="left">
                                        <table class="table7 table-bordered text-center align-top" style="font-weight:bold;  padding: 0px;">
                                            <thead style="background-color: red;">
                                                <tr>
                                                    <th  width="102px" height="49px !important"><p>OUTLIER</p></th>
                                                </tr>
                                            </thead>

                                        </table>
                                    </div>

                                    <div v-if="filters.classID != '' && filters.session_term_id != ''" class="right" >
                                        <table class="table1 pt-2 table-bordered align-top " style="font-weight:bold;  height:50px; padding: 0px;" v-for="(tt,i) in Total" :key="i">
                                            <thead class="" >
                                                <tr  height="49px" style="background-color: red;">
                                                    <th width="40px" style="text-align:center!important; vertical-align: middle!important;" ><p class="tilt1 pr-3"> 0 </p></th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                </div>

                                <div id="big" class="flex-container mb-4" v-if="Object.keys(summary).length > 0">
                                    <div class="left">
                                        <table class="table7 table-bordered text-center align-top " style="font-weight:bold;  padding: 0px;">
                                            <thead >
                                                <tr>
                                                    <th class="resp" width="100px" height="49px"><p>Total</p></th>
                                                </tr>
                                            </thead>
                                        </table>

                                    </div>

                                    <div v-if="filters.classID != '' && filters.session_term_id != ''" class="right" >
                                        <table class="table1 pt-2 table-bordered align-top " style="font-weight:bold;  height:50px; padding: 0px;" v-for="(tt,i) in Total" :key="i">
                                            <thead class="" >
                                                <tr  height="49px" >
                                                    <th width="40px" style="text-align:center!important; vertical-align: middle!important;" ><p class="tilt1 pr-3"> {{tt}} </p></th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                        <!--=========================BODY SECTION ENDS====================================-->
                </div>
            </div>
            <!--========================================CONTAINER ENDS=============================================-->

          </div>
        </div>
        <!-- summary breakdown modal  -->
        <b-modal size="lg" id="summary-breakdown" hide-footer :title="'Summary Breakdown for ' + subjName + ' '+ 'Grade '+ gradeIndex+' Distribution'">
          <summarybreakdown :my_modal="this.$bvModal" :subjName="subjName" :gradeIndex="gradeIndex" :filter="filters" />
        </b-modal>
    </div>

  </transition>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import Trend from "vuetrend";
// import PrintHeaderInfo from '@/Pages/Result/Reportsheet/ResultTemplates/Partials/PrintHeaderInfo'
import PrintHeaderInfo from '@/Pages/Result/Reportsheet/ResultTemplates/Partials/PrintHeaderInfo'
import summarybreakdown from './SummarySheetBreakdown';

import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
  props: {

  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    "print-header" : PrintHeaderInfo,
    summarybreakdown,

  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
        heading: "Summary Sheet ",
        subheading:
        "",
        icon: "vsm-icon pe-7s-graph1",
        currentTab: 'tab1',
        subschool: {},
        slickOptions2: {
        slidesToShow: 1,
        dots: true,
        },
        loading: false,
        schoolId: this.$page.props.auth.school.id,
        classes:{},
        filters:{
            classID:"",
            lga: '',
            search: "",
            session_term_id: "",
            class_school_id: "",
            programme_id: "",
            school_type: '',
            school_id: '',
            school_category: '',
        },
        localGovt: {},
        session_term:{},
        school_type: {},
        schools: {},
        getSchoolLoading: false,
        getClassesLoading: false,
        subjects:{},
        grades:{},
        summary:{},
        Total:[],
        subjName:"",
        gradeIndex:"",
        return_to_backend:{},
  }},

  methods: {
    getSchoolType() {
      var url = this.route('core.structure.school.type')
      axios
        .get(url)
        .then((res) => {
          this.school_type = res.data.data
        })
        .catch((err) => {})
    },
    fetchMoestLgas() {
        if  (this.$page.props.auth.user.user_type_id == 1) {
            let url = this.route('api.get_moest_lga')
            axios.get(url).then((res) => {
                this.localGovt = res.data
            })
        }
    },
    getSessionTerm(){
      let url = this.route('api.get_session_term');
        axios.get(url)
        .then(res => {
            this.session_term = res.data.data;
            let sessTerm = res.data.data.find(el => el.status == 'active');
            this.filters.session_term_id = sessTerm.id;
        })
    },
    getSchools() {
        this.getSchoolLoading = true;
      var url = this.route('core.structure.school.get')
      axios
        .post(url, { filters: this.filters })
        .then((res) => {
          this.schools = res.data.data
        })
        .catch((err) => {})
        .finally(() => { this.getSchoolLoading = false })
    },
    getClasses(){
      this.getClassesLoading = true;
      this.classes = {}
        if  (this.$page.props.auth.user.user_type_id == 3) {
            this.filters.school_id = this.schoolId
        }
        let url = this.filters.school_id ? "/result/admin/uploads/classesonly/fetch/" + this.filters.school_id : "/result/admin/uploads/classesonly/fetch"
      axios
      .get(url)
      .then(res => {
        this.classes= res.data;
        this.getClassesLoading = false;
      })
      .catch(err => {
        // swal("Error", "Unable to fetch classes", "error");
        this.getClassesLoading = false;
      })
    },
    getSubjects(){
      this.loading = true;
        if  (this.$page.props.auth.user.user_type_id == 3) {
            this.filters.school_id = this.schoolId
        }
      axios
      .post(route("result.admin.summarysheet.subjects.fetch"), this.filters)
      .then(res => {
        this.subjects = res.data;
        this.loading= false;
        this.getSummarySheet();
      })
      .catch(err => {
        swal("Error", "Unable to fetch subjects", "error");
        this.loading = false;
      })
    },
    getSummarySheet(){
      this.loading = true;
      axios
      .post(route("result.admin.summarysheet.fetch"), this.filters)
      .then(res => {
        this.summary = res.data.allGrade;
        this.Total = res.data.resTotal;
        this.return_to_backend = res.data;
        // console.log(this.return_to_backend);
        this.loading = false;
      })
      .catch(err => {
        swal("Error", "Unable to get summary", "error");
        this.loading = false;
      })

    },
    getGrades(){
      this.loading = true;
      axios
      .post(route("result.admin.summarysheet.grades.fetch"), this.filters)
      .then(res => {
        this.grades = res.data;
        this.loading = false;
      })
      .catch(err => {
        swal("Error", "Unable to get summary", "error");
        this.loading = false;
      })

    },

    getGradeIndex(k){
      this.gradeIndex = k;
    },

    breakdown(i){
      this.subjName = i;
      this.$bvModal.show('summary-breakdown', this.subjName, this.gradeIndex);
    },
    downloadExcel(){
      this.getSummarySheet();
      if  (this.$page.props.auth.user.user_type_id == 3) {
          this.filters.school_id = this.schoolId
      }
      // let url = "/result/admin/download/summary_excel"
      // axios.post(url, this.return_to_backend, this.filters)
      this.getSummarySheet();
      axios({
        url: "/result/admin/download/summary_excel",
        method: 'post',
        data: {
            filters: this.filters,
            backend_data: this.return_to_backend,
        },
        responseType: 'blob',
      })
      .then(res => {
        var fileURL = window.URL.createObjectURL(new Blob([res.data]));
        var fileLink = document.createElement('a');

        fileLink.href = fileURL;
        fileLink.setAttribute('download', 'result_summary.xlsx');
        document.body.appendChild(fileLink);

        fileLink.click();
      })
    }
  },
  mounted : function(){
    this.getSchoolType()
    this.fetchMoestLgas()
    this.getSessionTerm();
    this.getClasses();
  },
  watch: {
    'filters.session_term_id':function(){
    //   this.getSchoolProgrammes();
    },
    'filters.school_id':function(){
      this.getClasses();
    },
  }
};
</script>
<style scoped>
  /* .tilt{
    writing-mode: vertical-rl;
    transform:rotate(180deg);
  } */
  .table1 {
    float: left!important;
    height:200px;
    border-collapse: collapse;
  }
  .table7 {
    float: left!important;
    height:49px;
    border-collapse: collapse;
  }
  #table-container {
    height: 1800px;
    /* width: 200%; */
    display: inline-block;
    /* overflow-x: scroll; */

  }
  /* #big {
    display: inline-block;
    width:10000px;
  } */

  td,tr,th{
      padding:0px;

  }
  .table{
      padding:0px;
      margin:0px;
  }

  .slant{
    writing-mode: vertical-rl;
    transform: rotate(180deg);
  }

  .contain{
      width:100%;
      height:50px;
  }

    .flex-container {
    display: flex;
    flex-direction: row;

    }

  .right{
      display:inline-block;
      flex:30%;
      margin-left:-5px;
  }

  /* .left{
      display:inline-block;
      flex:70%;

  } */

  .tilt{
        writing-mode: vertical-rl;
        transform:rotate(180deg);


    }
    .tilt1{
        writing-mode: horizontal-tb;
        transform:rotate(360deg);


    }

    @media (max-width: 370px) {
  .flex-container {
    flex-direction: row;
  }
  #big {
    display: flex;
    padding: 0px !important;
  }

  .right{
      order:1;
      display:inline-block;
      margin-left:0px;

  }
  .left{
      order:2;
      display:inline-block;
  }

}
</style>
