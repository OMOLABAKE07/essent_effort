<template>
    <div>
       <VueElementLoading :active="createLoading" spinner="line-scale" color="var(--primary)" />
      <form @submit.prevent="updateQuiz()">
        <div class="row mb-3">
          <div class="col-sm-12" v-if="error">
            <div class="alert alert-danger">{{error}}</div>
          </div>
          <!-- <div class="col-sm-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Title</span>
                  </div>
                  <input
                  type="text"
                  class="form-control"
                  v-model="form.title"
                  name="name"
                  required
                  />
            </div>
          </div> -->
          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Duration (Minutes)</span>
                  </div>
                  <input
                  type="number"
                  class="form-control"
                  v-model="form.duration"
                  name="duration"
                  required
                  />
            </div>
          </div>
          
          <div class="col-sm-12 mb-3">
              <div class="input-group">
                  <div class="input-group-prepend">
                      <span class="input-group-text">Enable Quiz Report View</span>
                  </div>
                  <select class="form-control custom-select" v-model="form.view_report">                          
                      <option value="">--Select--</option>
                      <option value="yes">Yes</option>
                      <option value="no">No</option>                       
                  </select>
              </div>
          </div>
           <div class="col-sm-12 mb-3">
              <div class="input-group">
                  <div class="input-group-prepend">
                      <span class="input-group-text">Enable Random Questions</span>
                  </div>
                  <select class="form-control custom-select" v-model="form.enable_random">                          
                      <option value="">--Select--</option>
                      <option value="yes">Yes</option>
                      <option value="no">No</option>                       
                  </select>
              </div>
          </div>
          <div class="col-md-12 mb-3">
              <b-button variant="primary" type="button" class="float-right" @click="updateQuiz" v-if="quiz">Update</b-button>
              <b-button variant="primary" type="submit" class="float-right" v-else>Save</b-button>            
              <button type="button" class="mr-2 btn btn-link btn-sm float-right" @click="closeMe">Cancel</button>
          </div>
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
  
      props: {
          my_modal: Object,
          quiz: Object,
      },
      data() {
          return {
              form: {
                  title: '',
                  duration: '',
                  view_report: '',
                  enable_random: 'no',
              },
              createLoading: false,
              error: '',
          }
      },
  
      methods:{
          closeMe() {
              this.my_modal.hide("add-quiz");
          },
          updateQuiz(){
             this.createLoading = true
             this.form.data = this.quiz
              axios.post('/quiz/admin/updateQuizForAll', this.form)
              .then((res) => {
                console.log(res.data);
                toastr["success"]("Quiz updated successfully","Success");
                this.$emit('quizForAll')
                this.closeMe()              
              })
              .catch((err) => {
                swal("Error", "An error occured", "error");
              })
              .finally(() => {
                this.createLoading = false;
              });
          }
      },
      mounted() {
        console.log(this.quiz);
        if (this.quiz) {
          this.form.title = this.quiz.title 
          this.form.duration = this.quiz.duration 
          this.form.view_report = this.quiz.view_report 
          this.form.enable_random = this.quiz.enable_random 
        }
      }
  }
  </script>
  
  <style scoped>
  
  </style>