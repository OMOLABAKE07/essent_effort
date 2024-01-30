<template>
  <div class="main-card card">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
        />
    <form @submit.prevent="addToClass" enctype="multipart/form-data" >
      <div class="card-body shadow-none">
        <div class="row">
            <div class="col-md-12 mb-2">
                <div class="row mt-3">
                    <div class="col-md-5">
                        <img style="width:100%" class="img-fluid" :src="current.applicants && current.applicants.image" alt="">
                    </div>
                    <div class="col-md-7">
                        <div class="row">
                            <div class="col-md-12" v-if="current.applicants && current.applicants.learner_id">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Student Id</span>
                                    </div>
                                    <input type="text" class="form-control" v-model="current.applicants.learner_id"  disabled/>
                                </div>
                            </div>
                            <div class="col-md-12 mt-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Surname</span>
                                    </div>
                                    <input type="text" class="form-control" v-model="current.applicants.lname"  disabled/>
                                </div>
                            </div>
                            <div class="col-md-12 mt-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">First Name</span>
                                    </div>
                                    <input type="text" class="form-control" v-model="current.applicants.fname"  disabled/>
                                </div>
                            </div>
                            <div class="col-md-12 mt-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Other Name</span>
                                    </div>
                                    <input type="text" class="form-control" v-model="current.applicants.mname"  disabled/>
                                </div>
                            </div>
                            <div class="col-md-12 mt-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Date of birth</span>
                                    </div>
                                    <input type="date" class="form-control" v-model="current.applicants.dob"  disabled/>
                                </div>
                            </div>
                            <div class="col-md-12 mt-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Gender</span>
                                    </div>
                                    <select name="" class="form-control " disabled v-model="current.applicants.gender">
                                    <option value="">--Select Gender--</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    </select>
                                </div>
                            </div>  
                        </div>
                    </div> 
                </div>
            </div> 
        </div>  
        <div class="col-md-12 mt-3">
            <div class="alert alert-info">
                <p>Add student to class</p>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Classes</span>
                    </div>
                    <select class="form-control custom-select" v-model="current.class_school_id" required>
                        <option value="">-- choose --</option>
                        <option :value="sch.id" v-for="sch in school_classes" :key="sch.id">{{sch.name}} {{sch.armname}} ( {{ sch.p_name }} )</option>
                    </select>
                </div>
                <p class="mt-4">
                    <strong class="text-danger">Important information</strong> By clicking Admit student to your school, you agree that this applicant would be placed into your school with the selected class.
                </p>

            </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button  type="submit" class="btn btn-primary btn-sm" >Add student to class arm </button>
      </div>
    </form>
  </div>
</template>
  
<script>
  import VueElementLoading from "vue-element-loading";
  import toastr from "toastr";
  
  export default {
      components:{
          VueElementLoading,
      },
      props:['current', 'my_modal', 'lgas', 'apptypeId'],
      data(){
          return {
              loading:false,
              form:{school_placement_id:''},
              loading1:false,
              secSchools:[],
              school_classes:[],
              errorMssg:'',
              quota:0,
              secQuota: {},
              secQuotaStatus:true,
              secSchoolInfo:{student_placement_secondary:[]},
              randomNum:0,
              randText:''
          }
      },
      computed:{
          totalPlaced(){
              if(this.current.school.student_placement.length) {
                  return this.current.school.student_placement.length
  
              }
              return 0;
          }
      },
      methods:{
          closeMe(){
              this.my_modal.hide("add-to-class");
          },
          
         
          closeModalAndFetchRecord(){
              this.closeMe()
              this.$emit("created")
          },
          getSchoolClass(school_id){
            // if(this.current.applicants) {
            //     console.log(this.current.applicants)
            // }
              this.loading=true;
              axios.get(this.route("admission.transfer_placement.spa.get_school_classes", {school_id : school_id}))
              .then(res => {
                if(this.apptypeId==3) {
                   return  this.school_classes = res.data.data.filter(el => el.name == "JSS 1")
                }
                this.school_classes = res.data.data
  
              }).catch(err => {
                  this.loading=false;
                  
                  toastr.error(err.response.data)
                      
              }).finally(() => {
                  this.loading=false;
  
              })
          },
          addToClass(){
              this.$swal({
                  icon: "info",
                  title: "Add student to your school",
                  text: "Are you sure you want to perform this operation?",
                  showCancelButton: true,
                  confirmButtonText: "Yes Continue!",
                  cancelButtonText: "No, Exit!",
                  cancelButtonColor: "#d92550",
                  showCloseButton: true,
              }).then((result) => {
                  if (result.value) {
                      
                      this.loading = true;
                      let data ={...this.current}
                      
                      axios
                      .post(this.route("admission.transfer_placement.spa.add_to_class"), data)
                      .then((res) => {
                         
                         
                          toastr.success("Student placed successful");
                          this.$emit('created');
                          this.closeMe()
                      })
                      .catch((err) => {
                      })
                      .finally(() => {
                          this.loading = false;
                      });
                  } else {
                  this.$swal("Cancelled", "Operation Cancelled", "info");
                  }
             });
             
             
          },
          
      },
  
      mounted(){
          // console.log(this.current)
          this.current.applicants.gender=this.current.applicants.gender.toLowerCase();
          
          this.getSchoolClass(this.current.school_id)
          
      }
      
  }
  </script>
  
<style>
  
  </style>