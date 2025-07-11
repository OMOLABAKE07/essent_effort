<template>
    <transition name="fade" mode="out-in">
      <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

          <div class="main-card mb-4 mt-4 card" >
            <div class="card-header">
              <i class="header-icon pe-7s-graph1 icon-gradient bg-plum-plate"></i>Bece Summary Sheet
            </div>
            <div class="card-body">
  
              <!--========================================CONTAINER STARTS=============================================-->
              <div class="container">
                  <div class="card">
                          <!--=========================HEADER SECTION STARTS====================================-->
                      <div class="col-md-12 mt-2" >
                          <span style="font-size: 1.25rem !important">SUMMARY SHEET ON BECE GRADE DISTRIBUTIONS.</span>
                        <button
                          type="button"
                          @click="downloadExcel"
                          v-if="return_to_backend.subject && return_to_backend.subject.length"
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
                            <div class="col-md-3 mb-3">
                                  <div class="input-group">
                                      <div class="input-group-prepend">
                                      <span class="input-group-text">Session</span>
                                      </div>
                                      <select
                                      class="form-control custom-select"
                                      v-model="filters.session_id"
                                      >
                                      <option value="">--select--</option>
                                      <option v-for="item in session_term" :key="item.id" :value="item.id">{{ item.session_name }}</option>
                                      </select>
                                  </div>
                              </div>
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
                                
                            
                              <div class="col-md-3"
                              v-if="(filters.lga && filters.school_category && filters.school_type) ||
                                      (filters.lga && filters.school_category && filters.school_type && filters.school_id ) ||
                                      (filters.school_id  && filters.classID)"
                              >
                                  <button class="btn btn-success px-5" @click=" getSummarySheet()">
                                      <span v-if="loading"><i class="fa fa-spinner fa-spin fa-1x mr-2"></i> FECTCHING...</span>
                                      <span v-else>FETCH</span>
                                  </button>
                              </div>
                          </div>
                          <!--=========================TABLE STARTS====================================-->
                          <div class="container-fluid" style="overflow-x: scroll !important;">
                              <div id="table-container table-responsive-sm">
                                  <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                                  <div id="big" class="flex-container mt-2" v-if="Object.keys(summary_grades).length > 0">
                                    <div class="left">
                                        <table class="table1 table-bordered  align-top " style="font-weight:bold; width:100%;">
                                            <thead>
                                                <tr class="text-center">
                                                    <th style="height:50px !important;" class="resp p-4"><p>SUBJECTS</p></th>
                                                    <th style="height:50px !important;" v-for="(gr,i) in summary_grades" :key="i" class="p-4">
                                                      {{gr.grade}} ({{gr.min_score}} - {{gr.max_score}}) 
                                                    </th>
                                                    <th style="height:50px !important;" class="resp p-4"><p>TOTAL</p></th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="p-4 text-left" v-for="(subject, i) in summary_subjects" :key="i">
                                                    <td class="p-4">{{subject.subject_name}}</td>
                                                    <td class="text-center" v-for="(grade, index) in subject.result" :key="index">
                                                      {{grade}}
                                                    </td>
                                                </tr>
                                            </tbody>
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
              session_id: "",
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
          summary_grades:{},
        //   Total:[],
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
              this.school_type = this.school_type.filter(el=> {
                return el.id == 2 || el.id == 4
              })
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
            this.loading = true;
            axios
            .get(this.route('api.sessions'))
            .then((res) => {
              this.session_term = res.data;
              this.filters.session_id = this.$page.props.active_session.session.id
            })
            .catch((err) => {
              this.$swal("Error", "Error", "error");
            })
            .finally(() => {
              this.loading = false;
            });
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
      getSummarySheet(){
        this.loading = true;
        axios
        .post(route("admission.admin.bece.summarysheet.fetch"), this.filters)
        .then(res => {
            this.summary_grades = res.data.grades;
            this.summary_subjects = res.data.subject;
            // console.log(res.data)
            this.return_to_backend = res.data;
            this.loading = false;
            window.stop();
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
        // this.getSummarySheet();
        if  (this.$page.props.auth.user.user_type_id == 3) {
            this.filters.school_id = this.schoolId
        }
        // this.getSummarySheet();
        axios({
          url: "/admission/admin/bece/summarysheet/download/summary_excel",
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
          fileLink.setAttribute('download', 'bece_result_summary.xlsx');
          document.body.appendChild(fileLink);
  
          fileLink.click();
        })
      }
    },
    mounted : function(){
      this.getSchoolType()
      this.fetchMoestLgas()
      this.getSessionTerm();
    //   this.getClasses();
    },
    watch: {
      'filters.session_id':function(){
      },
    //   'filters.school_id':function(){
    //     this.getClasses();
    //   },
    }
  };
  </script>
  <style scoped>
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
      display: inline-block;
  
    }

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
  