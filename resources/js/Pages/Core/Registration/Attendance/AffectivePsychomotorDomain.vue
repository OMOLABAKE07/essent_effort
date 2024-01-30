<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>
          Affective & Psychomotor Domain   &nbsp; <b-badge href="#" variant="info" id="subTchManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
        </div>
        <b-popover :target="'subTchManager'"
                  :placement="'right'"
                  title="Allocate Subject Registration"
                  triggers="hover focus"
                  :content="'Kindly register students respective subject  e.g click on the icons to register course.'">
        </b-popover>
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">

                <b-row>
                    <b-col lg="12">
                        <!-- <div v-if="session_term == ''" role="alert" aria-live="polite" aria-atomic="true" class="alert alert-danger">
                            No active session-term set yet. Please, go back to the appropriate menu and set an active session-term for your school.
                        </div> -->
                        <div class="main-card mb-3 mt-3 card">
                            <VueElementLoading :active="subAllocationLoading" spinner="line-scale" color="var(--primary)" />
                            <div class="card-header">
                                <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                                    <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                                    Student subject registration for {{session_term}}
                                </div>
                                <div class="btn-actions-pane-right">
                                  <button v-if="this.$page.props.auth.user.user_type_id == 1 ||
                                    $page.props.auth.user.teacher.is_school_admin == 'yes'"
                                    class="btn btn-success" @click="resolveDomain()">
                                    Resolve Domain
                                  </button>
                                </div>
                            </div>
                           
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Session-Term</span>
                                            </div>
                                            <select class="form-control custom-select" v-model="ses_term_id">
                                                <option value="">-- Select Term -- </option>
                                                <option v-for="ses_term in sesTermAll" :key="ses_term.id"
                                                    :value="ses_term.id">{{ses_term.session_name + ' - ' + ses_term.term_name}}
                                                </option>
                                            </select>
                                        </div>
                                    </div>

                                    <div
                          class="col-md-3 mb-3"
                          v-if="this.$page.props.auth.user.user_type_id == 1"
                        >
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">LGA</span>
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="filters.lga"
                              @change="getSchools"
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
                        <div
                          class="col-md-3 mb-3"
                          v-if="this.$page.props.auth.user.user_type_id == 1"
                        >
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Category</span>
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="filters.school_category"
                              @change="getSchools"
                            >
                              <option value="">-- choose one --</option>
                              <option value="public">Public</option>
                              <option value="private">Private</option>
                            </select>
                          </div>
                        </div>
                        <div
                          class="col-md-3 mb-3"
                          v-if="this.$page.props.auth.user.user_type_id == 1"
                        >
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">School Type</span>
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="filters.school_type"
                              @change="getSchools"
                            >
                              <option value="">-- choose type --</option>
                              <option
                                v-for="(typ, index) in schoolType"
                                :key="index"
                                :value="typ.id"
                              >
                                {{ typ.type }}
                              </option>
                            </select>
                          </div>
                        </div>
                        <div
                          class="col-md-3 mb-3"
                          v-if="this.$page.props.auth.user.user_type_id == 1"
                        >
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span
                                class="input-group-text"
                                v-if="getSchoolLoading == true"
                              >
                                <i class="fa fa-spinner fa-pulse fa-1x"></i>
                              </span>
                              <span class="input-group-text" v-else
                                >School</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="filters.school_id"
                              @change="getClassDesc"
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
                                                <span class="input-group-text">Weeks</span>
                                            </div>
                                            <input type="text" class="form-control custom-select" readonly name="" id="" v-model="current_week">
                                            <!-- <select  class="form-control custom-select" v-model="current_week">
                                                <option value="">-- Select Week -- </option>
                                                <option v-for="(wk, index) in weeks" :key="index"
                                                    :value="wk.id">{{wk.week_name}}
                                                </option>
                                            </select> -->
                                        </div>
                                    </div>



                                    <div class="col-md-3 mb-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" v-if="getClassesLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                                                <span class="input-group-text" v-else>Available Classes</span>
                                            </div>
                                            <select class="form-control custom-select" v-model="classSchId"
                                                @change="getSchoolName();getRegisteredStudentsForDomains(classSchId, currentPage)">
                                                <option value="">-- Select Class --</option>
                                                <option v-for="cl_sch in class_school" :key="cl_sch.id" :value="cl_sch.id">{{cl_sch.name}}{{cl_sch.armname}}</option>
                                            </select>
                                        </div>
                                    </div>

                                </div><br>
                                <div v-if="class_school.length < 1" role="alert" aria-live="polite" aria-atomic="true" class="alert alert-info">
                                    <span class="font-weight-bold"> You are not allocated to any class</span>
                                </div>
                                <div v-if="subject_teachers" class="mb-3 card card-body table-responsive">

                                    <div class="row">
                                        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />

                                        <div class="col-md-12 col-lg-12 col-12">
                                            <!-- <div class="text-center my-2">
                                                <label class="font-weight-bold mx-4" for="affective"><input type="radio" name="switchDomain" id="affective" v-model="switchDomain"  value="affective"> Affective</label>
                                                <label class="font-weight-bold mx-4" for="psychomotor"><input type="radio" name="switchDomain" id="psychomotor" v-model="switchDomain"  value="psychomotor"> Psychomotor</label>
                                            </div> -->
                                            <table class="table table-hover table-bordered">
                                                <thead>
                                                    <th>#</th>
                                                    <th style="width:20%">Student's Name </th>
                                                     <th style="width:40%">Mark Affective Domain </th>
                                                     <th style="width:40%">Mark psychomotor </th>
                                                </thead>
                                                <tbody v-for="(reg, index) in students.data" :key="index">
                                                    <td>{{ index +1 }}</td>
                                                     <td>
                                                      <div class="align-middle widget-content p-0">
                                                      <div class="widget-content-wrapper">
                                                        <div class="widget-content-left mr-3">
                                                          <img width="42" height="50" :src="reg.image" alt="" class="rounded" />
                                                        </div>
                                                        <div class="widget-content-left">
                                                          <div class="widget-heading">{{ reg.lname + ' ' + reg.fname + ' ' + reg.mname }}</div>
                                                          <div class="widget-subheading">
                                                            {{reg.sex }} {{reg.religion}}
                                                          </div>
                                                        </div>
                                                        <div class="widget-content-right">
                                                          <div class="badge badge-danger">{{ reg.userid }}</div>
                                                        </div>
                                                      </div>
                                                      </div>
                                                    </td>
                                                    <td class="p-2  ">
                                                      <table class="table table-hover table-bordered table-striped">
                                                        <thead>
                                                          <tr>
                                                            <th>Name</th>
                                                            <th v-for="(m, mar_i) in 5" :key="mar_i">{{mar_i +1}}</th>
                                                          </tr>
                                                        </thead>
                                                        <tbody>
                                                          <tr v-for="(af, af_i) in  reg.affective" :key="af_i" class="mb-2">
                                                            <td class="">
                                                              <span  style="font-size: 1rem">
                                                                {{af.name}}
                                                              </span>
                                                               <span :id="'show1'+af_i" style="float:right;background-color:#c0dbb9" class="badge " >{{af.value}}</span>
                                                                <span  :id="'spin1'+af_i" class=" fa fa-spinner fa-spin mySpinx" style="float:right"></span>
                                                            </td>
                                                            <td  v-for="(nums, i) in 5" :key="i">

                                                               <input type="radio"


                                                                :checked="i+1 == af.value"
                                                                class="mx-1" id="" :key="i" :value="i + 1"
                                                              @click="setDomainValue(i+1, reg.user_id, af.name,'affective',1,af_i, reg.session_term_week_id)"
                                                                >
                                                            </td>
                                                          </tr>
                                                        </tbody>
                                                      </table>

                                                    </td>
                                                     <td class="p-2">
                                                      <table class="table table-hover table-bordered table-striped">
                                                          <thead>
                                                            <tr>
                                                              <th>Name</th>
                                                              <th v-for="(m, mar_j) in 5" :key="mar_j">{{mar_j +1}}</th>
                                                            </tr>
                                                          </thead>
                                                          <tbody>
                                                            <tr v-for="(psy, index) in  reg.psychomotor" :key="index">
                                                              <td class="">
                                                                <span  style="font-size: 1rem">
                                                                  {{psy.name}}
                                                                </span>
                                                                <span  :id="'spin2'+index" class=" fa fa-spinner fa-spin mySpinx" style="float:right"></span>
                                                                <span :id="'show2'+index" style="float:right;background-color:#c0dbb9" class="badge ">{{psy.value}}</span>
                                                              </td>
                                                              <td  v-for="(nums, i) in 5" :key="i">

                                                                <input type="radio"
                                                                :checked="i+1 == psy.value"
                                                                 id="" :key="i" :value="i + 1"
                                                                  @click="setDomainValue(i+1, reg.user_id, psy.name,'psychomotor', 2,index,reg.session_term_week_id)"
                                                                >
                                                              </td>
                                                            </tr>
                                                          </tbody>
                                                      </table>
                                                         <!-- <ul class="list-unstyled">
                                                          <li v-for="(psy, index) in  reg.psychomotor" :key="index" >
                                                              <span class="d-inline-block" style="width: 23%;font-size: 1rem">
                                                              {{psy.name}}
                                                            </span>

                                                            <span class="ml-2" :id="'show2'+index">( {{psy.value}} )</span>
                                                            <span  :id="'spin2'+index" class=" fa fa-spinner fa-spin mySpinx"></span>

                                                              <input type="radio"
                                                                v-for="(nums, i) in 5"
                                                                :title="i+1 + ' marks'"
                                                                :name="psy.name + index"
                                                                :checked="i+1 == psy.value"
                                                                class="mx-1" id="" :key="i" :value="i + 1"
                                                                @click="setDomainValue(i+1, reg.user_id, psy.name,'psychomotor', 2,index)"
                                                              >
                                                          </li>
                                                        </ul> -->
                                                    </td>


                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <b-row>
                                    </b-row>
                                </div>
                            </div>
                            <div class="d-block text-right card-footer">
                                <pagination :links="students.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
                            </div>
                        </div>
                    </b-col>
                </b-row>

            </div>
          </div>
        </div>
        <div class="card-footer"></div>
      </div>
    </div>
  </div>
</template>

<script>
import Main from '@/Layout/Wrappers/baseLayout'
import PageTitle from '@/Layout/Components/PageTitle'
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import VueElementLoading from "vue-element-loading";
import toastr from 'toastr'
import Pagination from "@/Layout/Components/Pagination";


library.add(faTh);

export default {
  components: {
    Main,Pagination,
    PageTitle,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading
  },
  layout: (h, page) => h(Main, [page]),
  data(){
    return {
        heading: "Manage Student Attendance",
        subheading: "Manage Attendance",
        icon: "pe-7s-user icon-gradient bg-tempting-azure",
        loading: false,
        classDescId : '',
        domain_value: "",
        subAllocationLoading : false,
        staffs : {},
        subject_teachers: {},
        filter:{},
        filters: {
            school_id: this.$page.props.auth.school.id,
            lga: "",
            school_type: "",
            school_category: "",
        },
        class_school:{},
        classSchId:null,
        programmes: {},
        students: {},
        prog_id: '',
        switchDomain: 'morning',
        ses_term_id: '',
        class_descriptions:'',
        classDescId: '',
        className: '',
        getClassesLoading: false,
        session_term: '',
        schoolname: '',
        sesTermAll:'',
        st_active: Number,
        my_modal: Object,
        weekDays: {},
        loader:[[0]],
        weeks: {},
        currentPage:'',
        config: {},
        current_week: 0,
        schoolType: {},
        schools: {},
        localGovt: {},
        getSchoolLoading: false,
        weekdays : ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
        affectiveDomain : [ "Honesty",
                            "Neatness",
                            "Leadership",
                            "Punctuality",
                            "Self Control",
                            "Attentiveness in Class"],
        psychomotorDomain : [ "Crafts",
                            "Fluency",
                            "Handwriting",
                            "Games & Sports",
                            "Handling of Tools",
                            "Drawing & Painting"]
    }
},

  methods: {

    resolveDomain(){
      this.$swal({
            icon: "warning",
            title: "Resolve affective and Psychomotor domain issues ",
            text: "Are you sure you want perform this operation?",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
            showLoaderOnConfirm: true,
        }).then((result) => {
            if (result.value) {
              this.loading = true
                axios.post(this.route("core.structure.registration.resolveDomain"), {
                  sess_term_id: this.ses_term_id,
                  schoolCode: this.$page.props.auth.school.school_code
                })
                .then(res => {
                  toastr.success("Successful!", "Success");

                  this.$inertia.reload()
                })
                .catch(err =>{
                  this.$swal("Error", err.response.data.message, "error");
                }) 
                .finally(() => {
                  this.loading = false;
                })
            } else {
                this.$swal("Cancelled", "Operation Cancelled", "info");
                this.loading = false;
            }
        });
    },

    closeMe(param) {
      this.$bvModal.hide(param);
    },

    getActiveSessTerm(){
        let url = this.route('api.get_active_term');
        axios.get(url)
        .then(res => {
           this.st_active = res.data.data.id;
           this.ses_term_id = res.data.data.id;

          this.session_term = res.data.data.session.session_name + ' - ' + res.data.data.term.term_name;

        }).catch((err) => {
          this.$swal("Error", "Unable to fetch active session-term", "error");
        })
    },

    getAllTerm(){
        this.loading = true;
        axios
        .get(this.route('api.get_session_term'))
        .then((res) => {
          this.sesTermAll = res.data.data;
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    verify(user_subject, subject_id){
      var filterdData = user_subject.filter(ele=>{
        return ele.subject_id == subject_id
      })
      return filterdData.length;
    },

    calCulateDays(data){
        var count = 0
        // data.forEach(element => {
        //     var dt = this.formatData(element.content)[this.switchDomain]
        //     if(dt.is_present != null && dt.is_present==true){
        //         count ++;
        //     }
        // });
        return count
    },

    errorClick(){
        toastr.error("Day is not selected", "Success");
    },

    markAttendance(reg_id, wkId, index){
        if (this.ses_term_id, this.current_day) {
            document.getElementById('mark'+wkId+index).style.display = 'none';
            document.getElementById('spin'+wkId+index).style.display = 'block';
            // this.loading = true;
            axios({
                method: 'post',
                url: this.route("core.structure.registration.mark_attendance"),
                data: {
                    session_term_week_id: this.current_week,
                    reg_id: reg_id,
                    day: this.current_day,
                    switchDomain: this.switchDomain
                }
            }).then((res) => {
              this.getRegisteredStudentsForDomains(this.classSchId, this.currentPage)

              toastr.success("Successful!", "Success");

            })
            .catch((err) => {
              document.getElementById('mark'+wkId+index).style.display = 'inline';
              document.getElementById('spin'+wkId+index).style.display = 'none';
               toastr.error("Error", "Error");
            })
            .finally(() => {
              document.getElementById('mark'+wkId+index).style.display = 'inline';
              document.getElementById('spin'+wkId+index).style.display = 'none';
            this.loading = false;
            });
        }
    },

    formatData(data){
        return JSON.parse(data)
    },

    getSchoolName() {
        if(this.$page.props.auth.user.user_type_id == 1) {
            this.schools.filter(sch => {
                if(sch.id == this.filters.school_id){
                    this.schoolname = sch.school_name
                }
            })
        } else {
            this.schoolname = this.$page.props.auth.school.school_name
        }
        this.class_school.filter(cls => {
            if(cls.id == this.classSchId){
                this.className = cls.name + " "+ cls.armname
            }
        })
    },

    getRegisteredStudentsForDomains(class_id, url=false) {
      let uri = url ? url : this.route('core.structure.attendance.registered_student_for_domain');
      if(class_id){
        this.loading = true;

        axios
        .post(uri, {
          filters: {
            'session_term_id' : this.ses_term_id,
            'current_week' : this.current_week,
            'days' : this.weekDays,
            'class_id': class_id
          }
        })
        .then((res) => {
          this.students = res.data.data;

        })
        .catch((err) => {
          if(err.response.status == 405) {
            toastr.error(err.response.data)
          }
          this.loading = false
        })
        .finally(() => {
          this.loading = false
        })

       }
    },
    getNextPage(k){
      this.currentPage = k;
      this.getRegisteredStudentsForDomains(this.classSchId, k)
    },

    getAttendanceConfig(){
        this.loading = true
        let uri = this.route('core.structure.attendance.get-attendance-config')
        axios
            .post(uri,  { filters: this.filters })
            .then((res) => {
            this.loading = false
            this.config = res.data.data;
            })
            .catch((err) => {
            this.loading = false
            })
            .finally(() => {
            this.loading = false
            })
    },
    getWeeks(filters = null, url = false) {
      this.loading = true
      let uri = this.route('core.structure.attendance.get-week')
      axios
        .post(uri,  { filters: this.filters })
        .then((res) => {
          this.loading = false
          this.weeks = res.data;
        })
        .catch((err) => {
          this.loading = false
        })
        .finally(() => {
          this.loading = false
        })
    },
    getClassDesc(id){
        this.getClassesLoading = true;
          let url = this.route('api.all_school_classes', {school_id: this.filters.school_id,});
          axios.get(url)
          .then(res => {
              this.class_school = res.data.data;
              this.getClassesLoading = false;
          }).catch(err=>{
              this.getClassesLoading = false;
          })
    },
    getWeekDays(filters = null, url = false) {
        this.students = {};
        if(filters)
        this.filters.weekId = filters;
      this.loading = true
      let uri = this.route('core.structure.attendance.get-date-range')
      axios
        .post(uri,  { filters: this.filters })
        .then((res) => {
          this.loading = false
          this.weekDays = res.data;
          var date = new Date();
          this.current_day = date.getFullYear()+'-'+(Number(date.getMonth())+1) +'-'+date.getDate()

          if(this.classSchId){
            getRegisteredStudentsForDomains(this.classSchId, this.currentPage)
          }
        })
        .catch((err) => {
          this.loading = false
        })
        .finally(() => {
          this.loading = false
        })
    },
    setDomainValue(val, id, d, domain_type, num, index, initial_week_id) {
      document.getElementById('show'+num+index).style.display = 'none';
      document.getElementById('spin'+num+index).style.display = 'inline';

      let payload = {
        domain_name: d,
        user_id: id,
        session_term: this.ses_term_id,
        weeks: initial_week_id,
        avl_class: this.classSchId,
        domain_type:  domain_type,
        domain_value: Number(val),
        sessTerm: this.session_term,
        schoolName: this.schoolname,
        className: this.className

      }
        axios
        .post( this.route('core.structure.attendance.mark_domain'),  payload)
        .then((res) => {
          toastr.success("Operation succcess");
          this.getRegisteredStudentsForDomains(this.classSchId, this.currentPage);
          document.getElementById('show'+num+index).style.display = 'inline-block';
          document.getElementById('spin'+num+index).style.display = 'none';
        })
        .catch((err) => {
          toastr.error("Network error, please try again later");
          this.loading = false
          document.getElementById('show'+num+index).style.display = 'inline-block';
          document.getElementById('spin'+num+index).style.display = 'none';
        })
        .finally(() => {
          this.loading = false
          document.getElementById('show'+num+index).style.display = 'inline-block';
          document.getElementById('spin'+num+index).style.display = 'none';
        })

    },

    getSchoolType() {
      var url = this.route("core.structure.school.type");
      axios
        .get(url)
        .then((res) => {
          this.schoolType = res.data.data;
        })
        .catch((err) => {});
    },
    getSchools() {
      this.getSchoolLoading = true;
      var url = this.route("core.structure.school.get");
      axios
        .post(url, { filters: this.filters })
        .then((res) => {
          this.schools = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.getSchoolLoading = false;
        });
    },
    fetchMoestLgas() {
      if (this.$page.props.auth.user.user_type_id == 1) {
        let url = this.route("api.get_moest_lga");
        axios.get(url).then((res) => {
          this.localGovt = res.data;
        });
      }
    },

    reloadData(){
        this.getAttendanceConfig();
        this.getWeeks();
        this.getWeekDays(this.$page.props.active_week.week.id)
        this.getActiveSessTerm();
        this.getAllTerm();
        this.getSchoolType();
        this.fetchMoestLgas();
        this.current_week = this.$page.props.active_week.week.id
    },
  },
  mounted: function () {
        this.reloadData();
        this.switchDomain = 'affective'
        this.domain = this.affectiveDomain
        if (this.$page.props.auth.user.user_type_id != 1) {
            this.getClassDesc();
        }
  },
  watch : {
      "switchDomain" : function(){
          if(this.switchDomain == 'affective'){
              this.domain = this.affectiveDomain
          }
          if(this.switchDomain == 'psychomotor'){
                this.domain = this.psychomotorDomain
          }
      }
  }
}
</script>
<style scoped>
.mySpinx{
    display: none;
  }
</style>
