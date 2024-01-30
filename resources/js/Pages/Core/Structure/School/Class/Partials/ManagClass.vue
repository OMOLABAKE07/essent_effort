<template>
  <div class="main-card card">
        <div class="row" v-if="has_permission('core.structure.school.class.manage')">
            <div class="col-md-12 col-lg-12 col-xl-12">
                <div class="mb-3 card">
                    <div class="card-header-tab card-header">
                    <div
                        class="card-header-title font-size-lg text-capitalize font-weight-normal"
                    >
                        <i class="header-icon lnr-apartment mr-3 text-muted opacity-6"> </i>
                      Add Class Arm to  {{ class_info.name }}
                    </div>

                    </div>
                    <div class="card-body">
                         <VueElementLoading
                                :active="loading"
                                spinner="line-scale"
                                color="var(--primary)"
                                />
                        <form action=""  @submit.prevent="addClass">
                            <div class="row mb-3 px-4 my-4">
                                <div class="col-md-3 col-4 my-3" v-for="(item, index) in class_desc" :key="item.id">
                                   <input type="checkbox" 
                                   :id="index" 
                                   v-model="item.avail_status" 
                                   :value="item.id"> 
                                  <label :for="index">{{ item.name }}</label>
                                </div>
                            </div>
                            <div class="col-12 text-right">
                                <button type="submit" class="btn btn-primary">Add Class</button>
                            </div>
                        </form>
                        <div class="table-responsives">
                        
                        </div>
                    </div>

                    <div class="card-footer">
                    <!-- <pagination :links="schools.links" v-on:fetchDataFrom="getNextPage($event)"></pagination> -->
                    </div>
                </div>
            </div>
        </div>
        <div class="alert alert-danger" v-else>
          <p>You do not have permission for this</p>
        </div>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
export default {
  props: {
    my_modal: Object,
    class_info: Object,
    school_id: Number,
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
  },
  data() {
    return {
      loading: false,
      filters : {},
      form : {},
      class_desc : {},
      class_desc_id : []
    };
  },
  methods: {
    closeMe() {
        this.$emit('classCreated')
      this.my_modal.hide("add-class");
    },
    getAvaliableDesc(){
        this.loading = true
       var url = this.route('core.structure.classes.get_all_class_desc', {class_programme_id:this.class_info.class_programme_id, school_id : this.school_id});
        axios.get(url)
        .then(res=>{
            if(res.data.status){
                this.loading = false
                this.class_desc = res.data.data
            }
        }).catch(err=>{
            this.loading = false

        })
    },
    addClass(){
         this.loading = true
       var url = this.route('core.structure.classes.save_class');
        axios.post(url, {class_desc_id : this.class_desc, school_id:this.school_id})
        .then(res=>{
            this.$emit('class-created')
            this.closeMe('add-class')
        }).catch(err=>{
            this.loading = false
        })
    },
  
    closeMe(modal_name) {
      this.my_modal.hide(modal_name);
    },
  },
  mounted() {
      this.getAvaliableDesc()
  },
};
</script>

<style>
</style>
