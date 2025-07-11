<template>
<div class="main-card card">
     <form @submit.prevent="updateTeacher" enctype="multipart/form-data">
      <div class="card-body">
        <div class="row">
        <div class="col-md-4">
            <ImageUpload :prev_img="form.user.image" @imgData="getDataImg($event)" />
        </div>
          <div class="col-md-8">
            <div class="row">
                <div class="col-md-12 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Student Id</span>
                        </div>
                        <input type="text" class="form-control" v-model="form.user.userid"  required/>
                    </div>
                </div>
                <div class="col-md-12 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Surname</span>
                        </div>
                        <input type="text" class="form-control" v-model="form.user.lname"  required/>
                    </div>
                </div>
                <div class="col-md-12 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">First Name</span>
                        </div>
                        <input type="text" class="form-control" v-model="form.user.fname"  required/>
                    </div>
                </div>
                <div class="col-md-12 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Other Name</span>
                        </div>
                        <input type="text" class="form-control" v-model="form.user.mname"  required/>
                    </div>
                </div>             
                <div class="col-md-12 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Gender</span>
                        </div>
                        <select name="" class="form-control custom-select" required="" v-model="form.user.sex">
                          <option value="">--Select Gender--</option>
                          <option value="male">Male</option>
                          <option value="female">Female</option>
                        </select>
                    </div>
                </div>
            
            </div>
          </div>
            <div class="col-md-12 mt-3">
                <div class="alert alert alert-info  shadow-sm">
                    <div class="d-flex justify-content-between">
                        <p>Change the current school for this student</p>
                        <button class="btn btn-success" @click.prevent="$bvModal.show('select-school')">Change school</button>
                    </div>
                    <div class="scholl" v-if="!sts">
                        <p>You previously selected <b>{{form.school.school_name}}</b> school for this student</p>
                        <input type="hidden" name="" id="" v-model="form.school_id">
                    </div>
                     <div class="scholl" v-else>
                        <p>You've  selected <b>{{sch_n}}</b>  for this student</p>
                        <input type="hidden" name="" id="" v-model="form.school_id">
                    </div>
                </div>
            </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm" :disabled="!form.school_id">Update Student</button>
      </div>
    </form>
     
  </div>
</template>
<script>
import VueMask from 'v-mask';
import toastr from "toastr";
import ImageUpload from '@/Layout/Components/ImageUpload';
import VueElementLoading from "vue-element-loading";

export default {
    components: {
    VueMask,
    ImageUpload,
    VueElementLoading,
  },
  props:['my_modal', 'data'],
  data() {
      return {
        form:this.data,
          selected:{},
          lgas: [],
          sch_n: '',
          sts: false,
          loading:false
      }
  },
  methods: {
    updateTeacher() {
        this.loading = true;
        let url = this.route("core.users.students.update_student");
        let form_data = new FormData;
        form_data.append('id', this.form.user.id);
        form_data.append('student_id', this.form.user.userid);
        form_data.append('lname', this.form.user.lname);
        form_data.append('fname', this.form.user.fname);
        form_data.append('mname', this.form.user.mname);
        form_data.append('sex', this.form.user.sex);
        form_data.append('school_id', this.form.school_id);

        axios.post(url, form_data)
        .then(res => {
            this.loading = true;
            this.closeMe();
            this.$emit('updated');
            toastr.success("Teacher updated Successfully");

        }).catch(err => {
            this.loading = true;

            toastr.error("Unable to update teacher");
        }).finally(() => {this.loading = false})
    },
    getDataImg(data){
        
        this.form.user.image = data;
        this.form.newImg = true
    },
    showSch(data) {
        this.sch_n = data.name
        this.form.school_id = data.id;
        this.sts  = true
    },
    closeMe() {
      this.my_modal.hide("edit-student");
    },
    fetchLgas() {
        let url = this.route('api.get_my_lga');
        axios.get(url)
        .then(res => {
            this.lgas = res.data;
        })
    }
  },
  mounted() {
      this.fetchLgas();
       this.form.newImg = false;
  },
}
</script>