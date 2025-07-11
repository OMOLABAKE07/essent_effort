<template>
<div class="main-card card">
      <VueElementLoading
                    :active="loading"
                    spinner="line-scale"
                    color="var(--primary)"
        />
     <form @submit.prevent="createTransfer" enctype="multipart/form-data">
        <div class="card-body">
          <div class="alert alert-info shadow-sm" v-if="error_mssg">
            <h4>{{error_mssg}}</h4>
          </div>
          <div class="row">
            <!-- <div class="col-md-12">
              <div class="alert alert-info" >
                  <p class="font-weight-bold">Please Enter Teacher's OG - Number</p>
                  <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">OG Number</span>
                      </div>
                      <input type="text" class="form-control" v-model="form.teacher_id" required />
                      <div class="input-group-append">
                        <button class="btn btn-primary" v-if="searchLoading" type="button" >
                          <span class="fa fa-spinner fa-spin"></span>
                        </button>
                        <button class="btn btn-primary" type="button" v-else 
                          @click.prevent="getDetails(form.teacher_id)">Search
                        </button>
                      </div>
                  </div>
              </div>
            </div> -->
            <div v-if="details" class="my-3">
              <div class="row">
                <div class="col-md-3">
                  <img :src="details.image" alt="" class="w-100">
                </div>
                <div class="col-md-9">
                  <table class="table table-bordered table-sm">
                    <tr>
                      <th>Fullname</th>
                      <th>{{ details.lname+' '+details.fname+' '+details.mname }}</th>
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
                  <a 
                      :href="profileLink(details.id)"
                      tabindex="0"
                      class="btn btn-success text-center"
                      target="blank"
                  >
                      <i class="dropdown-icon lnr-user font-weight-bold underline"></i> 
                      View Profile
                  </a>
                </div>
                <div class="container">
                  <h5>Transfer History</h5>
                  <div class="row">
                    <div class="col-md-12">
                      <div class="table-responsive">
                        <table class="table table-hover table-bordered" >
                            <thead class="text-center">
                                <th>#</th>
                                <!-- <th>Teacher Details</th> -->
                                <th class="text-center" >Transferred from</th>
                                <th class="text-center" >Status</th>
                                <th class="text-center" >Transferred to</th>
                            </thead>
                              <tbody>
                                  <tr v-for="(user, index) in transfer_list" :key="index">
                                      <td>{{ index+1 }} </td>
                                      <td>
                                        <div class="widget-content p-0">
                                            <div class="widget-content-wrapper">
                                                <div class="widget-content-left mr-3">
                                                <img width="42" height="50" :src="user && user.prev_sch_logo" alt="" class="rounded" />
                                                </div>
                                                <div class="widget-content-left">
                                                  <div class="widget-heading">{{ user && user.prev_sch_name }}
                                                    <span class="badge badge-danger">{{ user && user.prev_sch_code }}</span>
                                                  </div>
                                                  
                                                  <div class="widget-subheading">
                                                      {{ user && user.prev_sch_lga +' LGA'}} &nbsp;
                                                      ( {{ user && user.old_sch_type }} )
                                                  </div>
                                                </div>
                                            </div>
                                        </div>
                                      </td>
                                      <td class="text-center" style="vertical-align:middle">
                                          {{user.session_name}}
                                          <div :class="{'text-info':user.status == 'pending', 'text-danger' : user.status == 'declined', 'text-success' : user.status == 'approved'}">
                                            <i class="fa fa-arrow-right fa-2x mt-2 mb-2" aria-hidden="true"></i>
                                          </div>
                                          <span class="badge" :class="{'badge-info':user.status == 'pending', 'badge-danger' : user.status == 'declined', 'badge-success' : user.status == 'approved'}"  >
                                            {{user.status}}
                                          </span>
                                      </td>
                                      <td>
                                        <div class="widget-content p-0">
                                            <div class="widget-content-wrapper">
                                                <div class="widget-content-left mr-3">
                                                <img width="42" height="50" :src="user && user.new_sch_logo" alt="" class="rounded" />
                                                </div>
                                                <div class="widget-content-left">
                                                  <div class="widget-heading">{{ user && user.new_sch_name }}
                                                    <span class="badge badge-danger">{{ user && user.new_sch_code }}</span>
                                                  </div>
                                                  
                                                  <div class="widget-subheading">
                                                      {{ user && user.new_sch_lga +' LGA'}} &nbsp;
                                                      ( {{ user && user.new_sch_type }} )
                                                  </div>
                                                </div>
                                            </div>
                                        </div>
                                      </td>
                                      
                                  </tr>
                              </tbody>
                            <!-- <tfoot class="bg-danger" v-else style="width:100%;"> -->
                              <!-- <div v-else class="alert alert-dark">
                                  No Transfer Record Found
                              </div> -->
                            <!-- </tfoot> -->
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="container alert alert-info mx-4 " style="margin-top:0px !important;">
                  <h3 class="text-center">Transfer Arena</h3>
                  <h6 class="text-center">
                    Please use the below filter to narrow down to the 
                    school you wish to put {{ details.lname+' '+details.fname }}
                  </h6>
                  <div class="row px-3">
                    <div class="col-12">
                      <div class="row" v-if="details">
                          <div class="row">
                            <div class="col-md-6 my-3">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text">School LGA</span>
                                </div>
                                <select
                                  class="form-control custom-select"
                                  v-model="school_select.lga"
                                  @change="getSchool(school_select)"
                                >
                                  <option value="">--Choose LGA--</option>
                                  <option v-for="lga in lgas" :value="lga.id" :key="lga.id">
                                    {{ lga.lganame }}
                                  </option>
                                </select>
                              </div>
                            </div>
                              <div class="col-md-6 my-3">
                                <div class="input-group">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text">School Type</span>
                                  </div>
                                  <select
                                    class="form-control custom-select"
                                    v-model="school_select.school_type"
                                    @change="getSchool(school_select)"
                                  >
                                    <option value="">--Choose --</option>
                                    <option
                                      v-for="sch_t in school_type"
                                      :value="sch_t.id"
                                      :key="sch_t.id"
                                    >
                                      {{ sch_t.type }}
                                    </option>
                                  </select>
                                </div>
                              </div>
                            <div class="col-md-12 my-3">
                              <v-select 
                                class="v-select"
                                label="school_name"
                                v-model="school_select.school_id"
                                :options="schools" 
                                :required="true"
                              ></v-select>
                            </div>
                          </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-12 my-2 mx-3"
                v-if="warning_show"
                >
                  <span class="mr-3 font-weight-bold">
                    You are initiating a transfer for 
                    {{ details.lname+' '+details.fname   }}. 
                    Please click on confirm to continue
                  </span> 
                  <button type="button" class="mr-2 btn btn-link btn-sm text-danger" @click.prevent="clearDetails">
                      Cancel
                  </button>
                  <button type="button" class="btn btn-primary btn-sm" @click.prevent="confirmDetails">
                      Confirm
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="d-block text-right card-footer">
          <button type="button" class="mr-2 text-danger btn btn-link btn-sm" @click="closeMe">Cancel</button>
          <button type="submit" class="btn btn-primary btn-sm" v-if="confirm">Initiate Transfer</button>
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
  props:['my_modal', 'data','staff_no'],
  data() {
    return {
      form: {},
      selected:{},
      teacher_data:{},
      sch_n: '',
      loading:false,
      details:false,
      confirm:false,
      getClassesLoading: false,
      getLgaLoading: false,
      searchLoading:false,
      filters: {},
      localGovt: {},
      school_adm_cat: {},
      school_type: {},
      schools: [],
      error_mssg:"",
      school_programmes:[],
      warning_show:false,
      lgas:[],
      class_school:[],
      transfer_list:{},
      school_select: {
        school_id : {},
      },
    }
  },
  
  methods: {
    createTransfer() {
        this.loading = true;
        let url = this.route("staff_transfer.createTransfer", {
          teacher_data : this.teacher_data,
          school_select: this.school_select
        });
        axios.post(url, this.form)
        .then(res => {
            this.loading = false;
            toastr.success("Transfer made Successfully");
            this.$emit("transfer-created");
            this.closeMe();
        }).catch(err => {
            this.loading = false;
            toastr.error("Unable to make transfer");
        }).finally(() => {this.loading = false})
    },
    getSchools(id){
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
    fetchMoestLgas() {
      let url = this.route('api.get_moest_lga')
      axios.get(url).then((res) => {
        this.localGovt = res.data
      })
    },
    getSchoolProgrammes(schid) {
        this.getLgaLoading =  true;
      let url = this.route('api.school_programme', {school_id:schid});
        axios.get(url)
        .then(res => {
            this.lgas = res.data.data;
            this.getLgaLoading = false;
        }).catch(err=>{
            this.getLgaLoading = false;
        })
    },
    getSchoolType() {
      var url = this.route('core.structure.school.type')
      axios
        .get(url)
        .then((res) => {
          this.school_type = res.data.data
        })
        .catch((err) => {})
    },
    getSchCategory() {
      var url = this.route(
        'core.structure.school.get_school_admission_category',
      )
      axios
        .get(url)
        .then((res) => {
          this.school_adm_cat = res.data.data
        })
        .catch((err) => {});
    },
    getPaginatedSchools(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.route('core.structure.school.paginated')
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          if (res.data.status) {
            this.schools = res.data.data
            this.warning_show = true;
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
      this.closeMe();
    },
    getSchool(filters = null) {
      this.loading = true
      axios
        .post(this.route('staff_transfer.get'), { filters: filters })
        .then((res) => {
          this.schools = res.data.data
          this.warning_show = true
        })
        .catch((err) => {
        })
        .finally(() => {
          this.loading = false
        })
    },
    fetchMoestLgas() {
      axios.get(this.route('api.get_moest_lga')).then((res) => {
        this.lgas = res.data
      })
    },
    profileLink(id) {
      let profile_link = this.route("profile", { user_id: id });
      return profile_link;
    },
    getDetails(teacher_id) {
      this.searchLoading = true;
       this.tableStatus = false;
      axios
          .get('staff_transfer/searchedTeacher/'+ teacher_id)
          .then((res) => {
            this.transfer_list = res.data.tranfer_history
            this.school_select.lga = this.transfer_list.state_lga_id

            if(res.data.data){
              this.details = res.data.data;
              this.teacher_data = res.data.data;
              this.form.userid = teacher_id;
              this.form.user_id = res.data.id;
              this.form.dob = res.data.dob;
              this.form.image = res.data.image;
              this.form.from = res.data.schid;
              this.form.type = 'Teacher Transfer';
            }
            else{
             toastr.error("User with the id "+teacher_id+" does not exist ","Ooops!!!");
            }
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
      this.fetchMoestLgas();
      this.getSchCategory();
      this.getSchoolType();
      this.form.teacher_id = this.staff_no
      this.getDetails(this.form.teacher_id)
  },
}
</script>
<style scoped>
.v-select {
  background-color:white !important;
}
</style>