<template>
  <div class="main-card card">
    <!-- <form @submit.prevent="createAccount"  v-if="form_visibity"> -->
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-body">
        <div class="row">
          <div class="col-12" v-if="this.$page.props.auth.school.school_type_id < 2">
            <div class="alert alert-danger">
              <span class="font-weight-bold">
                You School is not Eligible for BECE Application
              </span>
            </div>
          </div>
          <div class="col-12" v-else>

            <div class="alert alert-info" v-if="$page.props.auth.school.school_category == 'public'">
              <div class="row">
                <div class="col-6">
                  Please Click this button to import your student
                </div>
                <div class="col-6">
                  <button class="btn btn-primary" @click.prevent="importStudent()" type="button">Import JSS3 Students</button>
                </div>
              </div>
            </div>


            <form action="" @submit.prevent="verifyPos" enctype="multipart/form-data" v-else>
                    <!-- <h4 class="text-center mb-2">Step 1</h4> -->
               
                    <div class="my-3">
                        <div class="row">
                            <div class="col-md-6 mt-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Pay Code</span>
                                    </div>
                                    <input type="text" class="form-control" v-model="form.pay_code"  required/>
                                </div>
                            </div>

                            <div class="col-md-6 mt-3">
                                <div class="input-group">
                                    <div class="custom-file" style="display:none !important">
                                        <input type="file" class="custom-file-input" id="inputGroupFile01" aria-describedby="inputGroupFileAddon01" 
                                            @change="onFileChange" :accept="fileType" ref="myFile"
                                        >
                                        <label class="custom-file-label" for="inputGroupFile01"></label>
                                    </div> 
                                    <div class="py-2">
                                        <button class="btn btn-info" @click.prevent="selectFile"><i class="fa fa-upload mr-2"></i> Upload Payment Proof</button>
                                        <p style="margin-bottom: 2px !important">{{fileName}}</p>
                                        <!-- <p class="text-danger text-small" v-if="(fileName != '') && fileExt !== 'jpg'">
                                            *Only Images (.jpg, .png) files are allowed 
                                        </p>
                                        <p class="text-danger text-small" v-if="(fileName != '') && fileExt !== 'png'">
                                            *Only Images (.jpg, .png) files are allowed 
                                        </p> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="container py-0 pt-2 text-right">
                            <button class="btn text-warning" @click.prevent="closeMe">Cancel</button>
                            <button class="btn text-white btn-warning"  :disabled="(fileName == '') || (false)" type="submit">Upload</button>
                        </div>
                    </div>
            </form>

          </div>
        </div>
      </div>
    <!-- </form> -->
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
export default {
  props: {
    my_modal: Object,
    transaction: {},
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
  },
  data() {
    return {
      loading: false,
      form: {},
      fileExt: '',
      fileType: '',
      fileName: '',
      file: '',
      errorMsg: '',
      details: false
    };
  },
  methods: {
    createAccount() {
      this.loading = true;
      this.form.admSession = this.$page.props.active_session.id;
      axios
        .post(route("admission.client.ce.create_application"), this.form)
        .then((res) => {
          if(res.data.status){
            toastr["success"]("Account Created Successfully","Success");
            this.closeMe()
            this.$emit('applicant-created')
          }else{
            this.errorMsg = res.data.message;
          }
        })
        .catch((err) => {
          this.$swal("Error", err.response.data.message, "error");
        })
        .finally(() => {
          this.loading = false;
        })
    },

    downloadStudentsTemplate() {
            this.loading = true;
            axios({
                    url: this.route("admission.client.bece.downloadCsv"),
                    method: 'post',
                    data: {
                        data: this.$page.props.auth.school,
                    },
                    responseType: 'blob',
                }).then((response) => {
                    if (response.status == 260) {
                         return   this.$swal({
                                icon: 'error',
                                title: 'Error...',
                                html: "Selected class doesnt have a class arm",
                            });
                    } 
                     var fileURL = window.URL.createObjectURL(new Blob([response.data]));
                     var fileLink = document.createElement('a');

                     fileLink.href = fileURL;
                     
                     fileLink.setAttribute('download',  this.$page.props.active_session.session.session_name +"_"+ this.$page.props.auth.school.school_name+
              "_BECE_student_template.xlsx");
                     document.body.appendChild(fileLink);

                     fileLink.click();
                }).catch(() =>{})
                .finally(() => this.loading= false);
        },

    closeMe() {
      this.my_modal.hide("pos-proof");
    },
    
    clearDetails() {
      this.details = false;
      this.confirm = false;
    },

    confirmDetails() {
      this.confirm = true;
    },

    getSchDetails(sch) {
      this.form.prev_sch_id = sch.id;
      this.form.prev_sch_name = sch.school_name;
      this.form.prev_sch_address = sch.address;
      this.form.prev_sch_category = sch.school_category;
    },

    fetchMoestLgas() {
      let url = this.route('api.get_moest_lga')
      axios.get(url).then((res) => {
        this.localGovt = res.data
      })
    },

    getDetails(leaners_id) {
      this.searchLoading = true;
       this.tableStatus = false;
      axios
          .get(route('admission.getApplicantDetails', {leaners_id : leaners_id}))
          .then((res) => {
            if(res.data){
              this.details = res.data;
              this.form.lname = res.data.lname;
              this.form.mname = res.data.mname;
              this.form.fname = res.data.fname;
              this.form.gender = res.data.sex;
              this.form.dob = res.data.dob;
              this.form.image = res.data.image;
              this.form.admission_id = this.admission_id;
              this.form.address = res.data.address;
              this.form.prev_sch_name = res.data.school_name;
              this.form.prev_sch_id = res.data.school_id;
              this.form.prev_sch_lga_id = res.data.state_lga_id;
              this.form.prev_sch_head_teacher = res.data.prev_sch_head_teacher;
              this.form.prev_sch_address = res.data.school_address;
              this.form.prev_sch_category = res.data.school_category;
              this.form.type = 'Screening Test';
            }
            else
             toastr.error("User with the id "+leaners_id+" does not exist","Ooops!!!");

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

    importStudent(){
      this.loading = true
      this.$swal({
        icon: "warning",
        title: "Import Student",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
           let uri = this.route('admission.client.bece.import', { school_id:this.$page.props.auth.school.id })
          axios
            .post(uri, {admission:this.admission})
            .then((res) => {
               toastr["success"]("Students Imported successfully", "Success");
               this.$emit('student-imported')
               this.closeMe();
            })
            .catch((err) => {
            })
            .finally(() => {
              this.loading = false
            })
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
     
    },

    onFileChange(e) {
          const file = e.target.files[0];
          const splittedFileType = file.type.split('/')[0];
          const splittedFileExt = file.type.split('/')[1];
          this.fileType = splittedFileType;
          this.fileExt = splittedFileExt;
          this.fileName = file.name;
          /////function to convert to base64
          let reader = new FileReader();
          reader.onloadend = (e)=>{
              let photo = e.target;
              this.file = photo.result;
          };
          reader.readAsDataURL(file);        
    },
 
    verifyPos(){
        this.loading = true;
        let payload = {
            school_id : this.$page.props.auth.school.id,
            pay_code : this.form.pay_code,
            transaction : this.transaction,
            fileData: this.file
        }
          axios({
              url: this.route('admission.client.bece.pos-verify.verify'),
              method: 'post',
              data: payload
              })
              .then((response) => {
                this.$swal("Success", "Uploaded successfully", "success");
                  this.closeMe()
              })
              .catch((err) => {
                  if(err.response.data.message) {
                       this.$swal("Error", err.response.data.message, "error");
                  }
                  else {
                      this.$swal("Error", err.response.data.error, "error");
                  }
                  
          }).finally(() => {
              this.loading = false;

          });    
    },
    selectFile(){
        const elem = this.$refs.myFile;
        elem.click();
    },

    getPrimarySchools(lga_id) {
      this.loading = true
      let uri = this.route('core.structure.school.primary', { lga_id, school_type_id:1 })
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
      // console.log(this.transaction)
  },
};
</script>

<style>
</style>