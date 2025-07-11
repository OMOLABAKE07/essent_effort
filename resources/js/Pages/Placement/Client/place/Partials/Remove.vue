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
                        FROM
                    </div>
                    <div class="card-body mt-0 pt-0">
                        <p>{{current.school.school_name}}</p>
                        <div v-if="current.school.cachment_areas.length">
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
                                
                            </div>
                            <div v-else-if="Number(quota) > 0 && Number(quota) - Number(totalPlaced) < 1 ">
                                <div class="alert alert-warning ">
                                     <h5>This school has exhausted its quota please contact your ZEO to increase your quota </h5>
    
                                </div>
                            </div>
                            <div v-else class="alert alert-warning ">
                                <h5>Placement Quota not set for this session. Please contact your ZEO for activation </h5>
    
                            </div> -->

                        </div>
                        <div v-else>
                            <div class="alert alert-warning shadow-sm">
                                <p>This school doesnt have any placement school</p>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-5">
                                <img style="width:100%" class="img-fluid" :src="current.user.image" alt="">
                            </div>
                            <div class="col-md-7">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Student Id</span>
                                            </div>
                                            <input type="text" class="form-control" v-model="current.user.userid"  disabled/>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Surname</span>
                                            </div>
                                            <input type="text" class="form-control" v-model="current.user.lname"  disabled/>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">First Name</span>
                                            </div>
                                            <input type="text" class="form-control" v-model="current.user.fname"  disabled/>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Other Name</span>
                                            </div>
                                            <input type="text" class="form-control" v-model="current.user.mname"  disabled/>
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
                                    <input type="date" class="form-control" v-model="current.user.dob"  disabled/>
                                </div>

                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Gender</span>
                                    </div>
                                    <select name="" class="form-control " disabled v-model="current.user.sex">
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
            <div class="col-md-6 mb-2">
                <div class="card">
                    <div class="card-header">
                        TO
                    </div>
                    <div class="card-body mt-0 pt-0">
                        <p>{{secSchoolInfo.school_name}}</p>
                        <div class="alert alert-danger shadow-sm" v-if="errorMssg !=''">
                            <h4>
                                <small class="text-danger">{{errorMssg}}</small>
                            </h4>
        
                        </div>
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div  class='alert alert-info'>
                                    <div class="alert alert-warning shadow-sm">
                                        <p>
                                            This is the current placement school for {{current.user.lname + ' ' +  current.user.fname}}.
                                            Should you wish to change this student placement, click the button below to remove student from this School <br> <br>
                                            <b>NOTE:</b> This action will remove student from this school, and would require you to add this student from the 
                                            place tab to your desired choice of school 
                                        </p>
                                    </div>
                                    <h5>Quota Information</h5>
                                    <div class="mt-3">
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
                                    <button 
                                        type="button" @click="generateNum()" 
                                         class="btn btn-danger btn-lg btn-block">
                                       REMOVE FROM THIS SCHOOL
                                    </button>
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
        <!-- <button  type="submit" class="btn btn-primary btn-sm" >Create</button> -->
      </div>
    </form>
    <!-- Modal -->
    <b-modal id="generate" hide-footer title="Deletion Validation">
        <ConfirmDelete @created="closeModalAndFetchRecord" :my_modal="$bvModal" :current="current" />
    </b-modal>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import ConfirmDelete from "./Confirm.vue"
export default {
    components:{
        VueElementLoading,ConfirmDelete,
    },
    props:['current', 'my_modal', 'lgas'],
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
            randomNum:0,
            randText:'',
            admission_session:{session_id:0},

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
            this.my_modal.hide("remove-placemet");
        },
        save(){
            if(!this.form.school_placement_id==null) {
                return toastr.error("You need to select at least one school")
            }
            let payload={
                user_id: this.current.user.id,
                registration_b4_placement: this.current.id,
                primary_school_id: this.current.school.id,
                school_placed: this.form.school_placement_id
            }
            this.loading=true;
            axios.post(this.route("placements.client.create"),payload )
            .then(res => {
                this.$emit("created");
                this.closeMe();
                toastr.success("Added successfully")
                this.loading=false;

            }).catch(err => {
                this.loading=false;
                if(err.response.status == 405) {
                    toastr.error("Selected Secondary school  has exceeded its quota limit")
                    this.errorMssg="Selected Secondary school  has exceeded its quota limit";
                }
                else if(err.response.status == 400) {
                    toastr.error(err.response.data)
                    this.errorMssg="Quota not set for selected secondary school, please contact your ZEO";
                }
            }).finally(() => {
                this.loading=false;

            })
            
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
        closeModalAndFetchRecord(){
            this.closeMe()
            this.$emit("created")
        },
        continueProcess(val){
            this.secQuota={}
            this.secSchoolInfo=val;
            if(!val.placement_quotas.length) {
                return this.secQuotaStatus=false;
            }

            // Quota for active session term
            let quota = val.placement_quotas.find(el => el.session_id == this.admission_session.session_id);
            if(!quota) {
               return this.secQuotaStatus=false;
            } 
            this.secQuota=quota;this.secQuotaStatus=true;
        },
        generateNum() {
            this.current.text = Math.floor(100000 + Math.random() * 900000)
            this.$bvModal.show("generate")
        },
        flagError() {
            toastr.error("You need to type the generated text ")
        }
        
    },

    mounted(){
        this.admission_session= JSON.parse(localStorage.getItem("bdrty"));

        this.current.school.placement_quotas.forEach(item => {
            if(item.session_id == this.admission_session.session_id) {
                this.quota=Number(item.quota)

            }
            
        })
        this.continueProcess(this.current.user.student_placement.secondary_school);
        
    }
    
}
</script>

<style>

</style>