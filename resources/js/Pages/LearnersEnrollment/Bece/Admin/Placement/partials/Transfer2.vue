<template>
<div class="main-card card">
      <VueElementLoading
                    :active="loading"
                    spinner="line-scale"
                    color="var(--primary)"
        />
     <form @submit.prevent="placeStudent" enctype="multipart/form-data">
      <div class="card-body">
        <div class="alert alert-info shadow-sm" v-if="error_mssg">
            <h4>{{error_mssg}}</h4>
          </div>
        <div class="row">
            
          <div v-if="details" class="my-3">
            <div class="row">
              <div class="col-md-3">
                <img :src="details.image" alt="" class="w-100">
              </div>
              <div class="col-md-9">
                <table class="table table-bordered table-sm">
                  <tr>
                    <th>Fullname</th>
                    <th>{{ details.lname+' '+details.fname+' '+details.lname }}</th>
                  </tr>
                  <tr>
                    <th>Date of Birth </th>
                    <th>{{ details.dob }}</th>
                  </tr>
                  <tr>
                    <th>Address</th>
                    <th>{{ details.address }}</th>
                  </tr>
                  <tr>
                    <th>Current School</th>
                    <th>{{ details.school_name }}</th>
                  </tr>
                  <tr>
                    <th>Gender</th>
                    <th>{{ details.sex }}</th>
                  </tr>
                </table>

              </div>
              <div class="col-12 my-3">
                <div class="row" v-if="details">
                     <div class="col-md-6 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                            <span class="input-group-text" v-if="getProgrammeLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                            <span class="input-group-text" v-else>Programmes</span>
                            </div>
                            <select
                            class="form-control custom-select"
                            v-model="filters.programme_id"
                            @change="
                               getClasses(filters.programme_id);
                            "
                            >
                            <option value="">-- choose type --</option>
                                <option v-for="program in my_programmes" :key="program.id" :value="program.id">
                                    {{program.prog_code}}
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text" v-if="getClassesLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                        <span class="input-group-text" v-else>Class</span>
                    </div>
                    <select class="form-control custom-select" v-model="details.class_school_id">
                        <option value="">--Select Class--</option>
                        <option v-for="cl_sch in class_school" :key="cl_sch.id" :value="cl_sch.id">{{cl_sch.name}}{{cl_sch.armname}}</option>
                    </select>
                  </div>
                    </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm">Place Student</button>
      </div>
    </form>
  </div>
</template>
<script>
import VueMask from 'v-mask';
import toastr from "toastr";
import ImageUpload from '@/Layout/Components/ImageUpload';
import vSelect from 'vue-select'
import VueElementLoading from "vue-element-loading";

export default {
    components: {
    VueMask,
    ImageUpload,
    VueElementLoading,
    'v-select': vSelect,
  },
  props:['my_modal', 'data', 'user', 'admission'],
  data() {
      return {
        form: {},
          selected:{},
          sch_n: '',
          loading:false,
          details:false,
          confirm:false,
          getClassesLoading: false,
          getProgrammeLoading: false,
          searchLoading:false,
          filters: {},
          localGovt: {},
          school_adm_cat: {},
          school_type: {},
          schools: [],
          error_mssg:"",
          school_programmes:[],
          my_programmes:[],
          class_school:[],
          getClassesLoading: false,
      }
  },
  
  methods: {
    placeStudent() {
        this.loading = true;

        this.$swal({
        icon: "warning",
        title: "Place Student to Class",
        text: "Are you sure you want to Perform this operation ?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
        }).then((result) => {
          if (result.value) {
            let url = this.route("learners_enrollment.bece.admin.placement.place_student_to_class", {school_id : this.$page.props.auth.school.id});
              axios.post(url, this.details)
              .then(res => {
                  this.loading = false;
                  toastr.success("Transfer created Successfully");
                  this.$emit("transfer-created");
                  this.closeMe();

              }).catch(err => {
                  this.loading = false;
                  toastr.error("Unable to create student");
              }).finally(() => {this.loading = false})
            } else {
              this.$swal("Cancelled", "Operation Cancelled", "info");
              this.loading = false;
            }
          });

        
    },
    getClasses(id){
        this.getClassesLoading = true;
          let url = this.route('learners_enrollment.bece.admin.placement.get_school_classes', { programme_id : id });
          axios.get(url)
          .then(res => {
              this.class_school = res.data.data;
              this.getClassesLoading = false;
          }).catch(err=>{
              this.getClassesLoading = false;
          })
    },
    getDataImg(data){
        this.form.image = data;
    },
     fetchMoestLgas() {
      let url = this.route('api.get_moest_lga')
      axios.get(url).then((res) => {
        this.localGovt = res.data
      })
    },
    getSchoolProgrammes(schid) {
        this.getProgrammeLoading =  true;
      let url = this.route('api.school_programme', {school_id:schid});
        axios.get(url)
        .then(res => {
            this.my_programmes = res.data.data;
            this.getProgrammeLoading = false;
        }).catch(err=>{
            this.getProgrammeLoading = false;
        })
    },
    getSchoolType() {
      var url = this.route('core.structure.school.type')
      axios
        .get(url)
        .then((res) => {
            // console.log(res.data.data);
          this.school_type = res.data.data
        })
        .catch((err) => {})
    },
    getSchoolAdmissionCategory() {
      var url = this.route(
        'core.structure.school.get_school_admission_category',
      )
      axios
        .get(url)
        .then((res) => {
          this.school_adm_cat = res.data.data
        })
        .catch((err) => {})
    },

    getPaginatedSchools(filters = null, url = false) {
      this.loading = true
      let uri = url ? url : this.route('core.structure.school.paginated')
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          if (res.data.status) {
            this.schools = res.data.data
          }
        })
        .catch((err) => {
        })
        .finally(() => {
          this.loading = false
        })
    },

    closeMe() {
      this.my_modal.hide("make-transfer");
    },
    confirmDetails() {
      this.confirm = true;
    },
    clearDetails() {
      this.details = false;
      this.confirm = false;
    },

    getDetails(leaners_id) {
      this.searchLoading = true;
       this.tableStatus = false;
      axios
          .get(route('quick_transfer.getApplicantDetails', {leaners_id : leaners_id, school_id : this.$page.props.auth.school.id}))
          .then((res) => {
            if(res.data){
              this.details = res.data;
              this.form.userid = leaners_id;
              this.form.user_id = res.data.id;
              this.form.dob = res.data.dob;
              this.form.image = res.data.image;
           
              this.form.type = 'Screening Test';
            }
            else
             toastr.error("User with the id "+leaners_id+" does not exist in this school","Ooops!!!");

            this.tableStatus = true;
            this.searchLoading = false;
          })
          .catch((err) => {
            this.details = false;
             this.tableStatus = false;
            this.$swal("Error", "Network Issue.Pls try again ", "error");
          })
          .finally(() => {
             this.searchLoading = false;
            })
    },

    getSchools(lga_id) {
      this.loading = true
      let uri = this.route('core.structure.school.primary', { lga_id, school_type_id:this.school_type })
      axios
        .post(uri)
        .then((res) => {
          if (res.data.status) {
            this.schools = res.data.data
          }
        })
        .catch((err) => {
        })
        .finally(() => {
          this.loading = false
        })
    },
   
  },
  mounted() {
     this.details = this.user.bece.user
     this.details.bece_id = this.user.bece.id
      this.details.admission = this.admission

      this.getSchoolProgrammes(this.$page.props.auth.school.id)
  },
}
</script>