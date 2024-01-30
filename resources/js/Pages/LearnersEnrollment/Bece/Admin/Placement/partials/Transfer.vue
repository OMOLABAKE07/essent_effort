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
              <div class="col-md-9 mb-4">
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
                <div 
                  class="col-md-12 mb-2"
                >
                    <div
                        class="col-md-12 mb-2"
                    >
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">School</span>
                      </div>
                      <select name="" id="" class="form-control" v-model="details.placed_school_id">
                        <option value="">--Choose School--</option>
                        <option v-for="(sch, i) in schools" :key="i" :value="sch.id">
                          {{sch.school_name}}
                        </option>
                      </select>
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
          lgas: {},
          lga: {},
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
        let url = this.route("learners_enrollment.bece.admin.placement.place_student", {school_id : this.$page.props.auth.school.id});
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
    },
    getClasses(id){
        this.getClassesLoading = true;
          let url = this.route('api.get_school_classes', { programme_id : id });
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
    getCatchmentSchool(schid) {
        this.loading = true
      let url = this.route('learners_enrollment.bece.admin.setup.catchment_area.get_school_catchment_area', {school_id:schid});
        axios.get(url)
        .then(res => {
            this.schools = res.data;
             this.loading = false;
        }).catch(err=>{
            this.loading = false;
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
              this.form.from = res.data.schid;
           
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
   
  },
  mounted() {
    // this.getDetails(this.user.userid)
    this.details = this.user
    this.details.admission = this.admission
      this.getCatchmentSchool(this.$page.props.auth.school.id);

  },
}
</script>