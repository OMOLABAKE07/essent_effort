<template>
  <div>
      <form action="" @submit.prevent="removeStudent">
            <VueElementLoading
            :active="loading"
            spinner="line-scale"
            color="var(--primary)"
            />
            <div class="card">
                <div class="card-body">
                    <div class="alert alert-info text-center">
                        <p>Please type the number you see below into the input field to confirm your decision on "Remove Student from Placed School"</p>
                        <h2 class=""><strong>{{current.text}}</strong></h2>

                    </div>
                    <input @input="checkVal" type="text" placeholder="Type number here"  v-model="randText" class="form-control">
                    <small v-if="status" class="text-danger">Your number is not the same with the generated Number</small>

                </div>
                <div class="card-footer">
                    
                    <div class="div mt-2">
                        <button :disabled="current.text != randText" class="btn btn-danger bn-lg btn-block">REMOVE STUDENT</button>
                    </div>
                </div>
            </div>
        </form>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";

export default {
    props:['my_modal', 'current'],
    components:{
        VueElementLoading,
    },
    data(){
        return {
            loading:false,
            randomNum:0,
            randText:'',
            status:false
        }
    },
    methods:{
        checkVal(){
            if(this.randText != this.current.text) {
                this.status=true;
            } else {
                this.status=false;
            }
        },
        removeStudent(){
            let payload = {
                user_id: this.current.user.id,
                placement_sch_id: this.current.user.student_placement.secondary_school.id,
                pry_sch_id: this.current.school.id,
                admission_session: this.current.user.student_placement.session_id,
            }
            this.loading=true;
            axios.post(this.route("placements.client.remove"),payload )
            .then(res => {
                toastr.success("Student removed from school successfully")
                this.loading=false;
                location.reload();

            }).catch(err => {
                this.loading=false;
                
            }).finally(() => {
                this.loading=false;

            })
        },
         closeMe(){
            this.my_modal.hide("generate");
        },
    }

}
</script>

<style>

</style>