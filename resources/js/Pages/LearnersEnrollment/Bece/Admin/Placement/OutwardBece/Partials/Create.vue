<template>
  <div class="main-card card">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
        />
    <form @submit.prevent="save" enctype="multipart/form-data" >
      <div class="card-body shadow-none">
        <div class="row">
            <div class="col-md-6 mb-2 border-right">
                <div class="card">
                    <div class="card-header">
                        JUNIOR SCH: {{ this.$page.props.auth.school.school_name }}
                    </div>
                    <div class="card-body">
                        <!-- <p>{{current.school.school_name}}</p> -->
                        <!-- <div v-if="current.school && current.school.bece_cachment_areas.length"> -->
                            <!-- <div v-if="Number(quota) > 0 && Number(quota) - Number(totalPlaced) > 0">
                                <div class="table-responsive">
                                    <table  class="table  table-lg table-hover table-striped">
                                        <tbody>
                                            <tr>
                                                <td>Total Quota</td>
                                                <td><span class="badge badge-success text-white">{{quota}}</span></td>
                                                <td>Total Placed</td>
                                                <td><span class="badge badge-info text-white">{{totalPlaced}}</span></td>
                                                <th>Available</th>
                                                <td><span class="badge badge-danger text-white">{{Number(quota) - Number(totalPlaced)}}</span></td>

                                            </tr>
                                        </tbody>
                                    </table> 

                                </div>
                                
                            </div> -->
                            <!-- <div v-else-if="Number(quota) > 0 && Number(quota) - Number(totalPlaced) < 1 ">
                                <div class="alert alert-warning ">
                                     <h5>This school has exhausted its quota for {{admission_session.session && admission_session.session.session_name}} quota session please contact your ZEO to increase your quota </h5>
    
                                </div>
                            </div> -->
                            <!-- <div v-else class="alert alert-warning ">
                                <h5>Placement Quota not set for  {{admission_session.session && admission_session.session.session_name}} quota session . Please contact your ZEO for activation </h5>
    
                            </div> -->

                        <!-- </div>
                        <div v-else>
                            <div class="alert alert-warning shadow-sm">
                                <p>This school doesnt have any placement school</p>
                            </div>
                        </div> -->
                        <div class="row">
                            <div class="col-md-5">
                                <img style="width:100%" class="img-fluid" :src="current.image" alt="">
                            </div>
                            <div class="col-md-7">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Student Id</span>
                                            </div>
                                            <input type="text" class="form-control" v-model="current.userid"  disabled/>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Surname</span>
                                            </div>
                                            <input type="text" class="form-control" v-model="current.lname"  disabled/>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">First Name</span>
                                            </div>
                                            <input type="text" class="form-control" v-model="current.fname"  disabled/>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Other Name</span>
                                            </div>
                                            <input type="text" class="form-control" v-model="current.mname"  disabled/>
                                        </div>
                                    </div>
                                   
                                    

                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Date of birth</span>
                                    </div>
                                    <input type="date" class="form-control" v-model="current.dob"  disabled/>
                                </div>

                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Gender</span>
                                    </div>
                                    <select name="" class="form-control " disabled v-model="current.sex">
                                    <option value="">--Select Gender--</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    </select>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
                <div class="alert alert-info mt-3 text-center" v-if="place_status == false">
                    <strong>Note:</strong>
                        Please check the Student's result to determine student's promotion status(using the Ministry Criteria for promoting BECE students).
                        If student meets the BECE Promotion Criteria:
                        Click on the <strong>Place into Senior School</strong> button to place student to the available school.
                    <br>

                    <button @click="placeStudent"
                        class="btn btn-primary mt-5" 
                        type="button"
                    >
                        Place into Senior School
                    </button>
                </div>
                <div class="alert alert-info mt-3 text-center" v-if="place_status == true">
                    <strong> Student  has already been placed</strong> <br>
                </div>
            </div>
            <div class="col-md-6 mb-2">
                <!-- Number(quota)> 1 && Number(quota) - Number(totalPlaced) != 0 -->
                <div  class="card">
                    <div class="card-header ">
                        CACHMENT SCHOOL: {{current.school_name}}
                    </div>
                    <div class="card-body">
                        <!-- <p>{{secSchools.find(item => item.school.id == form.school_placement_id).school.school_name}}</p> -->

                        <div class="alert alert-danger shadow-sm" v-if="errorMssg !=''">
                            <h4>
                                <small class="text-danger">{{errorMssg}}</small>
                            </h4>
        
                        </div>
                        <div class="row">
                            <!-- <div class="col-12 mb-2">
                                <div class="input-group">
                                    <div class="input-group-append">
                                        <div class="input-group-text">
                                            Placement School
                                        </div>
                                    </div>
                                    <select 
                                        name="" 
                                        required
                                        class="form-control custom-select input-select" 
                                        v-model="form.school_placement_id"
                                        id="one"
                                    >
                                        <option value="">select</option>
        
                                        <option v-for="(dt,i) in secSchools" :value="dt.school.id" :key="i" >
                                            {{dt.school.school_name}}
                                        </option>
                                    </select>
                                </div>
                            </div> -->
                        </div>
                        <div class="row mb-4">
                            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)"/>
                            <div class="col-md-12">
                                <h4 class="mb-3">Bece Result</h4>
                                <div class="table-responsive-sm bece">
                                    <table class="table table-sm table-striped table-hover">
                                        <thead>
                                            <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Subject</th>
                                            <th scope="col">Grade</th>
                                            </tr>
                                        </thead>
                                        <template  v-if="preview_bece.length">
                                            <tbody>
                                                <tr v-for="(stu, index) in preview_bece" :key="index">
                                                <td v-if="stu.score.grade != '-'" scope="row">
                                                    {{ index + 1 }}
                                                </td>
                                                <td v-if="stu.score.grade != '-'">
                                                    {{ stu.subject_name }}
                                                </td>
                                                <td v-if="stu.score.grade != '-'">
                                                    {{ stu.score.grade }}
                                                </td>
                                                </tr>
                                            </tbody>
                                        </template>
                                        <template v-else class="text-center">
                                            <div class="alert alert-info">
                                                <h3> Result not found</h3>
                                            </div>
                                        </template>
                                    </table>
                                </div>
                                <!-- <div  class='alert alert-info' v-if="form.school_placement_id != null || form.school_placement_id != ''">
                                    <h5>Quota Information for</h5>
                                    <strong> {{secSchoolInfo.school_name}}</strong>
                                    <div class="mt-3">
                                        <div v-if="secQuotaStatus" >
                                            <div>
                                                <table  class="table  table-lg table-hover table-striped">
                                                    <tbody>
                                                        <tr>
                                                            <td>Total Quota</td>
                                                            <td><span class="badge badge-success text-white">{{secQuota.quota}}</span></td>
                                                            <td>Total Placed</td>
                                                            <td><span class="badge badge-info text-white">{{secSchoolInfo.student_placement_secondary_count}}</span></td>
                                                            <th>Available</th>
                                                            <td><span class="badge badge-danger text-white">{{Number(secQuota.quota) - secSchoolInfo.student_placement_secondary_count}}</span></td>

                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div v-else>
                                            <h5>No quota found for this school</h5>
                                        </div>
                                        
                                    </div>
                                    <button 
                                        type="button" @click="save" 
                                        v-if="(form.school_placement_id != null || form.school_placement_id != '')
                                         &&
                                         secQuotaStatus
                                         &&
                                         (Number(secQuota.quota) - secSchoolInfo.student_placement_secondary_count) > 0
                                          " class="btn btn-success btn-lg btn-block">
                                        PLACE TO THIS SCHOOL
                                    </button>
                                </div> -->
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>  
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <!-- <button  type="submit" class="btn btn-primary btn-sm" >Create</button> -->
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
    props:['current', 'my_modal', 'lgas', 'session_id'],
    data(){
        return {
            loading:false,
            form:{school_placement_id:''},
            loading1:false,
            secSchools:[],
            errorMssg:'',
            quota:0,
            secQuota: {},
            secQuotaStatus:true,
            secSchoolInfo:{student_placement_secondary_count:0},
            quotaAvailable:false,
            admission_session:{session_id:0},
            preview_bece: {},
            place_status:false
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
    watch:{
        "form.school_placement_id":{
            handler: function(val) {
                this.cachmentArea(val)
            },
        }
    },
    methods:{
        closeMe(){
            this.my_modal.hide("set-placemet");
        },
        placeStudent(){
            this.$swal({
                icon: "info",
                title: "Place  " + this.current.lname + ' ' + this.current.fname + " to " + this.current.school_name,
                text: "Are you sure you want to perform this operation?",
                showCancelButton: true,
                confirmButtonText: "Yes Continue!",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
            }).then((result) => {
                if (result.value) {
                    // if(!this.form.school_placement_id==null) {
                    //     return toastr.error("You need to select at least one school")
                    // }
                    
                    axios
                    .post( this.route('admission.admin.bece.placement.place'), {
                        learner_id:this.current.userid,
                        junior_sch_id:this.current.current_sch_id,
                        senior_sch_id:this.current.snr_sch_id,
                        session:this.session_id,
                        bece_id:this.current.applicant_number
                    })
                    .then(res => {
                        this.$emit("created");
                        this.closeMe();
                        toastr.success("Student Successfully Placed")
                        this.loading=false;

                    }).catch(err => {
                        this.loading=false;
                    }).finally(() => {
                        this.loading=false;

                    })
                } else {
                this.$swal("Cancelled", "Operation Cancelled", "info");
                }
            });
            
            
        }, 
        randomIndex(mn,mx) {
            return Math.random() * (mx-mn) +mn;
        },
        fisherYatesShuffle(arr) {
            let newArr=[];
            for (let i = arr.length -1; i > 0; i--) {
                let j = Math.floor(Math.random() * i)
                let k = arr[i]
                arr[i] = arr[j]
                arr[j] = k
            }
            newArr.push(arr[0])
            if(arr.length >= 3) {
                newArr.push(arr[1], arr[2])
            } else if(arr.length >= 2) {
                newArr.push(arr[1])


            }

            return newArr;
            
        },
        cachmentArea(id){
            this.current.school.bece_cachment_areas.forEach(item =>{
                 if(item.school.id == id){
                    this.continueProcess(item.school);
                 }
            });            
        },
        continueProcess(val){
            this.secQuota={}
            this.secSchoolInfo=val;
            // if(!val.placement_quotas.length) {
            //     return this.secQuotaStatus=false;
            // }

            // Quota for active session term
            // let quota = val.placement_quotas.find(el => el.session_id == this.admission_session.session_id);
            // if(!quota) {
            //    return this.secQuotaStatus=false;
            // } 
            // this.secQuota=quota;this.secQuotaStatus=true;
        },
        preview_bece_result(filters = null) {
            this.loading=true;
            let learner_id = this.current.userid;
            let uri =
                "/admission/admin/bece/view_dossier/student_preview_bece_result/" +
                learner_id;
            axios
            .get(uri, { filters: filters })
            .then((res) => {
                this.preview_bece = res.data.registrations[0].results;
                this.applicant_no = res.data.registrations[0].applicant_no;
                this.session = res.data.session;
                this.loading = false;
            })
            .catch((err) => {})
            .finally(() => {
            this.loading = false;
            });
        },

        checkPlacementStatus() {
            this.loading=true;
            let learner_id = this.current.userid;
            let uri =
                "/admission/admin/bece/placement/placement_status/" +
                learner_id;
            axios
            .get(uri)
            .then((res) => {
                if(res.data.data == null){
                    this.place_status = false
                }else{
                    this.place_status = true
                }
            })
            .catch((err) => {})
            .finally(() => {
            this.loading = false;
            });
        },

        // placeStudent(){
        //     this.loading = true;
        //     axios
        //     .post( this.route('admission.admin.bece.placement.place'), {
        //         learner_id:this.current.user.userid,
        //         junior_sch_id:this.current.class_school.school_id,
        //         senior_sch_id:this.secSchools[0].school.id,
        //         session:this.current.session_term.session_id
        //     })
        //     .then((res) => {
        //         toastr.success("Student Successfully Placed");
        //         this.loading = false;
        //         this.closeMe()
        //     })
        //     .catch((err) => {
        //         toastr.error(err.response.data.message)
                

        //     })
        //     .finally(() => {
        //         this.loading = false
        //     })
        // }

        
    },

    mounted(){
        this.admission_session= JSON.parse(localStorage.getItem("bdrty"));
        if(this.current.school && this.current.school.bece_cachment_areas.length) {
            this.secSchools =this.fisherYatesShuffle(this.current.school.bece_cachment_areas)
            this.form.school_placement_id = this.secSchools[0].school.id
            // alert(this.secSchools[0].school.id) //8824

        }
        // console.log(this.current)
        // console.log(this.current.snr_sch_id)
        // this.current.school.placement_quotas.forEach(item => {
        //     if(item.session_id == this.admission_session.session_id) {
        //         this.quota=Number(item.quota)
        //         this.quotaAvailable = true;

        //     }
            
        // })
        this.preview_bece_result()
        this.checkPlacementStatus()
    }
    
}
</script>

<style>

</style>