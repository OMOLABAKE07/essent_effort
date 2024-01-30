<template>
    <div class="main-card card">
     <form >
      <div class="card-body">
        <div class="row">
          <div class="col-md-12">
            <div class="row">
                <div class="col-md-6 my-2">
                    <!-- <small class="text-muted">Filter by lgas</small> -->
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Lgas</span>
                        </div>
                        <select name="lgas" v-model="filters.lga" id="" class="form-control custom-select">
                            <option value="">--select--</option>
                            <option v-for="(lg,i) in lgas" :key="i" :value="lg.id">{{lg.lganame}}</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6 my-2">
                    <!-- <small class="text-muted">Filter by lgas</small> -->
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Name of school</span>
                        </div>
                        <input type="text" class="form-control" v-model="filters.search" @keyup="getPaginatedSchools"  required />
                    </div>
                </div>
            </div>
           
          </div>
          <div class="col-md-12 my-2" v-if="shcool_list">
               <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
              <div class="card">
                  <div class="card-body">
                    <table class="table table-sm table-striped table-bordered table-hover" v-if="schools.length">
                        <thead>
                            <tr>
                                <th >#</th>
                                <th>School name</th>
                                <th>Lga</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(sch, i) in schools" :key="i">
                                <td>{{i + 1}}</td>
                                <td>{{sch.school_name}}</td>
                                <td>{{sch.lga.lganame}}</td>
                                <td>
                                    <button class="btn btn-sm btn-success" @click.prevent="getSelectedSchool(sch.id, sch.school_name)">Choose</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="alert alert-info text-center shadow-sm" v-else>
                        <h5>No records found</h5>
                    </div>
                  </div>
              </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <!-- <button type="submit" class="btn btn-primary btn-sm">Create Teacher</button> -->
      </div>
    </form>
   
  </div>
</template>
<script>
import VueElementLoading from "vue-element-loading";
export default {
    props:['my_modal', 'lgas'],
    components: {
        VueElementLoading
    },
    data(){
        return {
            shcool_list: false,
            schools: '',
            lgas_props: this.lgas,
            filters:{},
            loading: false
        }
    },
    methods: {
        closeMe() {
         this.my_modal.hide("select-school");
        },
        getPaginatedSchools() {
            if(this.filters.search && this.filters.lga) {
                this.shcool_list=true;
                this.loading=true;
                axios.post(this.route('core.structure.school.paginated'),{filters: this.filters})
                .then(res => {
                    this.schools = res.data.data.data;
                   this.loading=false;
                }).catch(err => {this.loading=false})
                .finally(() => {
                   this.loading=false;
                })
            }
        },
       getSelectedSchool(id, name) {
           let payload = {
               id: id,
               name: name
           }
           this.$emit('chosen', payload);
           this.closeMe();
       },
     
    },
    mounted() {
        // this.fetchLgas();
    },
}
</script>