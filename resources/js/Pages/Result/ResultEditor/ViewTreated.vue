<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <!-- <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('result')">Result</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('result.edit.tiles')">Result Edit</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('result.edited.view')">Vet Results</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page">Treated Results </li>
        </ol>
    </nav> -->
    <div class="card-hover-shadow-2x mb-3 card">
        <div class="card-header-tab card-header">
            <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
            <i class="header-icon pe-7s-pen icon-gradient bg-amy-crisp"></i>
             Treated Results
            </div>
            <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
              <button type="submit" class="btn btn-focus mr-3"
                  @click="back()"><i class="pe-7s-back mr-2"></i> Return
              </button>
            </div>
        </div>
        <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Session Term</span>
                    </div>
                    <select class="custom-select form-control" v-model="filter.sessionTermID" >
                        <option v-for="st in sesterm" :value="st.id" :key="st.id">{{st.session.session_name + " " + st.term.term_name}}</option>
                    </select>
                  </div>
                </div>

                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Program</span>
                    </div>
                    <select class="form-control custom-select" v-model="filter.progId" @change="getClasses(filter.progId)">
                        <!-- <option value="">-- Select Programme -- </option> -->
                        <option v-for="prog in programmes" :key="prog.id"
                            :value="prog.id">{{prog.name}}
                        </option>
                      </select>
                  </div>
                </div>

                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text" v-if="getClassesLoading == true">
                        <i class="fa fa-spinner fa-pulse fa-1x"></i>
                      </span>
                      <span class="input-group-text" v-else>Class</span>
                    </div>
                    <select class="form-control custom-select" v-model="filter.classDescId" @change="getSubject(filter.classDescId)">
                        <option value="">-- Select Class --</option>
                        <option v-for="class_desc in class_descriptions" :key="class_desc.class_description_id"
                        :value="class_desc.class_description_id">{{class_desc.className}}</option>
                    </select>
                  </div>
                </div>

                <div class="col-md-3 mb-2">
                  <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text" v-if="getSubjectLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                          <span class="input-group-text" v-else> Subject</span>
                        </div>
                        <select class="form-control custom-select" v-model="filter.selectedSubj" >
                            <option value="">-- Select Subject --</option>
                            <option v-for="(subj,index) in class_subject" :key="index"
                            :value="subj.subject_id">{{subj.subject_name}}</option>
                        </select>
                    </div>
                </div>
              </div><br>
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div v-if="results.length > 0" class="scroll-area-lg">

                <div class="mb-3 card card-body shadow-none">
                <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                  <thead>
                    <tr>
                      <th width="3%">#</th>
                      <th width="7%">Photo</th>
                      <!-- <th width="10%">Student Reg</th> -->
                      <th>Student Details</th>
                      <th v-for="(type, index) in caType" :key="type.display_name"
                            :value="index">Old {{type.display_name}}</th>
                      <th> Old Exam</th>
                      <th>Old Total</th>
                      <th v-for="(type, index) in caType" :key="type.display_name +2"
                            :value="index">New {{type.display_name}}</th>
                      <th> New Exam</th>
                      <th>New Total</th>
                      <th width="6%">Entry Type</th>
                      <th >Edited By</th>
                      <th width="6%">Action Taken</th>
                      <!-- <th width="5%">Action</th> -->
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(res, index) in results" :key="index">
                      <td>
                        {{index + 1}}
                      </td>
                      <td>
                        <img style="width:40px"
                        class="img-fluid rounded-circle"
                        :src="res.st_image"
                        alt="Student Image"
                      />
                      </td>
                       <!-- <td>
                       {{res.st_user_id}}
                      </td> -->
                      <td>
                       {{res.st_fullname }} <br> ({{res.st_user_id}})
                      </td>
                      <td v-for="(ca,i) in JSON.parse(res.old_ca)" :key="i+2"  :class="{ 'display' : res.old_ca == null  }">
                          {{ca.entities | entityTotal(JSON.parse( res.new_ca))}}
                      </td>
                      <td v-for="(ca,i) in JSON.parse(res.new_ca)" :key="i+22" :class="{ 'display' : res.old_ca != null  }">
                          {{ca.entities | entityTotalForNull(JSON.parse( res.new_ca))}}
                      </td>
                       <td v-if="res.old_exam_score != null">
                       {{res.old_exam_score}}
                      </td>
                      <td v-else>
                        -
                      </td>
                      <td v-if="res.old_exam_score != null">
                        {{res.old_exam_score | overallTotal(JSON.parse(res.old_ca))}}
                      </td>
                      <td v-else>
                        -
                      </td>
                       <td v-for="(ca,i) in JSON.parse(res.new_ca)" :key="i+1">
                          {{ca.entities | entityTotal}}
                      </td>
                      <td>
                       {{res.new_exam_score}}
                      </td>
                      <td>
                        {{res.new_exam_score | overallTotal(JSON.parse(res.new_ca))}}
                      </td>

                      <td>
                        <div class="ml-1 badge badge-pill badge-success badge-success"
                          :class="{ 'badge-success': res.type == 'new',
                                    'badge-warning': res.type == 'edit' }"> {{res.type}} </div>
                      </td>
                      <td> {{res.fullname}} <br> ({{res.us_user_id}}) </td>
                      <td>
                        <div class="ml-1 badge badge-pill badge-success badge-success"
                          :class="{ 'badge-success': res.status == 'approved',
                                    'badge-danger': res.status == 'dissapproved',
                                    'badge-info': res.status == 'pending' }"> {{res.status}} </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
                </div>
            </div>
            <div v-if="results.length <= 0 && filter.selectedSubj != ''" class="alert alert-info text-center">
              <b>No Treated Result</b>
            </div>

        </div>

    </div>
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import Trend from "vuetrend";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { Inertia } from '@inertiajs/inertia';
import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode
);

export default {
components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    trend: Trend,
    Spinner,
    "font-awesome-icon": FontAwesomeIcon,
  },
layout: (h, page) => h(Main, [page]),
metaInfo() {
    return {
      title: "Result Editor"
    };
  },
data(){
    return{
        heading: "Treated Results",
        subheading:"",
        icon: "pe-7s-pen icon-gradient bg-mean-fruit",
        loading:false,
        getSubjectLoading:false,
        getClassesLoading:false,
        sesterm:{},
        class_descriptions:{},
        school_id: this.$page.props.auth.school.id,
        class_subject:{},
        results:[],
        resultsCA:{},
        caType:{},
        programmes: {},
        current_result:{},
        filter:{
            sessionTermID:"",
            // classDescID:"",
            selectedSubj:"",
            progId:"",
            classDescId:"",
        }
    }
},
filters: {
   //total CA
  entityTotal(ent, newca){
    if (ent != null) {
      let entity = Object.entries(ent);
      let tot = 0;
      entity.forEach(e => {
         tot = tot  + Number(e[1].score);
      });
      return (tot)?+(Math.round(tot + "e+2")  + "e-2"):'-';

    }else{
      // console.log(newca)
      let entity = Object.entries(newca);
      let tot = 0;
      entity.forEach(e => {
         tot = tot  + Number(e[1].max_score);
      });
      return '-';
    }
  },

   //total CA for null
  entityTotalForNull(ent, newca){
    if (ent != null) {
      let entity = Object.entries(ent);
      let tot = 0;
      entity.forEach(e => {
         tot = tot  + Number(e[1].max_score);
      });
      return '-';

    }
  },

  //overall total
  overallTotal(ex,ca){
    if (ca != null) {
      let arr = Object.entries(ca);
      let tot = 0;

      arr.forEach(a => {
        let ent = Object.entries(a[1].entities);
        ent.forEach(e => {
          tot = tot  + Number(e[1].score);
        });
      });
      let overall = tot + Number(ex);
      return (overall)?+(Math.round(overall + "e+2")  + "e-2"):'-';

    }else{
      return '-';
    }
  }
},
methods:{
         //set current result
    setCurrent(res) {
      this.current_result = res;
    },
    ////get all session term
    getAllSesterm(){
        this.loading = true;
        axios
        .get(route("api.get_session_term"))
        .then(res => {
            this.sesterm = res.data.data;
            let sessTerm = res.data.data.find(el => el.status == 'active');
            this.filter.sessionTermID = sessTerm.id
        })
        .catch(err => {
            // swal("Error", "Unable to fetch Data ", "error");
        })
        .finally(er => {
            this.loading = false;
        });
    },
    // function to get all programmes
    getProgramme(){
      this.loading = true;
      axios
          .get('/api/school-programme/' + this.school_id)
          .then((res) => {
            this.programmes = res.data.data;
            this.filter.progId = this.programmes[1].id;
          })
          .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.loading = false;
          })
    },

    // function to get all classes
    getClasses(){
        this.filter.classDescId = "";
        this.getClassesLoading = true;
        axios
        .get("/result/admin/uploads/classes/fetch/" + this.filter.progId)
        .then((res) => {
            this.class_descriptions = res.data.data;
            this.class_descriptions.forEach(class_description => {
                Object.assign(class_description, {className: class_description.name + '  ' + class_description.armname.toUpperCase()})
            });
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.getClassesLoading = false;
        });
    },

    //func to get subject based on the class selected
    getSubject(){
        this.filter.subjectId = "";
        this.getSubjectLoading = true;
        axios
            // .post("/result/admin/uploads/subjects/fetch", this.filter)
            .get("/api/programme-subject/" + this.filter.progId)
            .then((res) => {
              this.class_subject = res.data.data;
            })
            .catch((err) => {
            //   swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => {
              this.getSubjectLoading = false;
            })
    },
    //get ca type
    getType(){
      this.loading = true;
      this.errors = [];
      axios
          .post(route('result.admin.uploads.marks_configuration'),{progId:this.filter.progId, sessTerm:this.filter.sessionTermID})
          .then((res) => {
              this.caType = JSON.parse(res.data[0].ca_content);
          })
          .catch((err) => {
              // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
              this.loading = false;
          })
    },
    ////get student results
    viewTreated(filters = null, url = false){
        this.loading = true;
        let uri = url ? url: route("result.edit.admin.edited.treated.fetch")
        axios
        .post(uri,{filters:filters})
        .then(res => {
            this.results = res.data;
              //  this.caType = this.results ? this.results[0].ca: '' ;
            this.results.forEach((res) => {
              if (res.mname == null) {
                Object.assign(res, {
                  fullname: res.lname + "  " + res.fname,
                });
              } else {
                Object.assign(res, {
                  fullname:
                    res.lname + "  " + res.fname + "  " + res.mname,
                });
            }
            });

            this.results.forEach((res) => {
              if (res.st_mname == null) {
                Object.assign(res, {
                  st_fullname: res.st_lname + "  " + res.st_fname,
                });
              } else {
                Object.assign(res, {
                  st_fullname:
                    res.st_lname + "  " + res.st_fname + "  " + res.st_mname,
                });
            }

            });
        })
        .catch(err => {
            // swal("Error", "Unable to fetch Data ", "error");
        })
        .finally(er => {
            this.loading = false;
        });
    },

    back(){
      Inertia.visit(route("result.edit.admin.edited.view"));
    },
},
watch : {
  'filter.classDescId':function() {
      this.getSubject();
      this.viewTreated(this.filter);
      this.getType();
    },
  'filter.selectedSubj':function() {
    this.viewTreated(this.filter);
      this.getType();
      },
  'filter.sessionTermID':function() {
        this.viewTreated(this.filter);
        this.getType();
      },
  'filter.progId':function() {
        this.getClasses(this.filter.progId);
        this.getType();
        this.viewTreated(this.filter);
      },
},
mounted(){
    this.getAllSesterm();
    this.getProgramme();
},
}
</script>

<style scoped>
.profile{
      color: #16181b !important;
    }
    .profile:hover{
      text-decoration: none !important;
    }
    .img{
      width: 40px;
      height: 40px;
    }

    .display{
      display: none;
    }
</style>
