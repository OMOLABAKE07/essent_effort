<template>
  <div class="main-card card">    
      <VueElementLoading :active="ACLoading" spinner="line-scale" color="var(--primary)" />
      <div class="card-body">
          <form @submit.prevent="addGroup" >
                <div class="row">  
                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Program</span>
                        </div>
                        <select class="form-control custom-select" required v-model="form.programme_id" name="division" :class="{ 'is-invalid': form.errors.has('division') }">
                            <option value="">-- choose --</option>
                           <option
                              v-for="program in programmes"
                              :key="program.id"
                              :value="program.id"
                            >{{program.name}}</option>
                        </select>
                        <has-error :form="form" field="division"></has-error>
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Group Name</span>
                        </div>
                        <input type="text" class="form-control" v-model="form.name" name="name" :class="{ 'is-invalid': form.errors.has('name') }" required/>  
                        <has-error :form="form" field="name"></has-error>            
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Unit</span>
                        </div>
                        <input type="number" class="form-control" v-model="form.unit" name="unit" :class="{ 'is-invalid': form.errors.has('unit') }" required/>  
                        <has-error :form="form" field="unit"></has-error>            
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Pass Mark</span>
                        </div>
                        <input type="number" class="form-control" v-model="form.mark" name="mark" :class="{ 'is-invalid': form.errors.has('mark') }" required/>  
                        <has-error :form="form" field="mark"></has-error>            
                        </div>
                    </div>

                    <div class="col-md-12 mb-3 p-4 table-info w-100">
                        <input
                        autocomplete="off"
                        type="text"
                        v-model="query"
                        @keyup="searchSubject"
                        @keyup.enter="searchedSubject"
                        class="form-control input-circle-right"
                        placeholder="Search For Subjects here!!!"
                        />
                        <div
                          class="panel-footer bg-light "
                          v-if="programme_subject.length"
                          style="position:absolute; z-index:1000;"
                        >
                          <ul class="list-group">
                            <li
                              class="list-group-item"
                              id="hover"
                              v-for="subj in programme_subject"
                              :key="subj.id"
                              @click="getCurrent(subj)"
                            >{{subj.subject_code}} - {{subj.subject_name}}</li>
                          </ul>
                        </div>
                    </div>

                    <div v-if="current.length" class="scroll-area-xs col-12">
                        <table class="table table-sm table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                            <th width="5%">#</th>
                            <th width="8%">Subject code</th>
                            <th width="8%">Subject</th>
                            <th width="5%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(selected, index) in current" :key="selected.id">
                            <td>
                                {{index+1}}
                            </td>
                            <td>
                                {{selected.subject_code}}
                            </td>
                            <td>
                                {{selected.subject_name}}
                            </td>
                            <td class="text-center">
                                <i class="text-danger fa fa-trash fa-1x" @click="removeSubject(index)" style="cursor:pointer;"></i> 
                            </td>
                            </tr>
                        </tbody>
                        </table>  
                    </div>

                    <div class="col-md-12 mb-3">
                        <b-button variant="primary" type="submit" class="float-right">Save</b-button>
                        <button type="button" class="mr-2 btn btn-link btn-sm float-right" @click="closeMe">Cancel</button>          
                    </div>
                </div>
            </form>
      </div>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";

import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
  props: {
    my_modal: Object,
    programmes:Array,
  },
  components: {
    VuePerfectScrollbar, 
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,  
  },
  data(){
      return{  
    ACLoading : false,
    divisions: {},
    query: "",
    subjects:[],
    current:[],
    programme_subject:{},

    form: new Form({
        prog_id: '',
        name: '',   
        unit:2,
        mark:50,    
    }),
  }},
  
  methods: {

    closeMe() {
      this.my_modal.hide("add-group-subject");
    },
     getCurrent(rec) {
      var status = false;
      this.current.forEach(cur=>{
        if(cur.subject_code == rec.subject_code)
        status = true
      });
      if(!status)
      this.current.push(rec);
      else
       toastr["error"]("record already exist", "Error");
      
      this.programme_subject = [];
      this.query = "";
    },
    // function to remove subject from the list before sending to the server for storage
        removeSubject(id){
            this.current.splice(id, 1)
        },

    addGroup() {
        this.ACLoading = true
        this.form.post(this.route("core.structure.subjectGroup.create",{'subject':this.current}))
        .then(({ data }) => {
            this.ACLoading = false
            this.$emit('groupUpdated');
            this.closeMe();
            toastr.success("Operation Successful!", "Success");              
        })
        .catch((err) => {
            this.$swal(
                    "Not Saved",
                    err.response.data.message,
                    "error"
                );
            this.ACLoading = false
        })
    },

    searchedSubject() {
      this.loading = true;
      let uri = this.route("core.structure.subjects.searchsubject");
      axios
        .post(uri, { qry: this.query })
        .then((res) => {
          if (res.data[0]) {
            // Object.assign(res.data[0], {unit:2})
            this.current.push(res.data[0]);
          }
          this.query = "";
          this.subjects = [];
          this.loading = false;
        })
        .catch((err) => {
          toastr["error"]("record not found", "Error");
        });
    },
    searchSubject() {
      this.loading = true;

      if (this.query != "") {
        let uri = this.route("core.structure.subjects.searchsubject");
        axios
          .post(uri, { qry: this.query, programme_id : this.form.programme_id })
          .then((res) => {
            this.programme_subject = res.data.data;
            this.loading = false;
          })
          .catch((err) => {
            toastr["error"]("record not found", "Error");
          });
      }
      this.loading = false;
      this.programme_subject = [];
    },

  },

  mounted: function() {
  }
};
</script>

<style scoped>
</style>
