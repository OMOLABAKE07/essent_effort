<template>
  <div class="main-card mb-3 card">
          <div class="card-body">
            <h5 class="card-title">Activity Logs</h5>
            <div
              class="vertical-timeline vertical-timeline--animate vertical-timeline--one-column"
            >
              
              <div class="vertical-timeline-element" v-for="log in activity_data.data" :key="log.id">
                <div>
                      <span class="vertical-timeline-element-icon bounce-in">
                          <i class="badge badge-dot badge-dot-xl badge-success"></i>
                      </span>
                      <div class="vertical-timeline-element-content bounce-in">
                        <h4 class="timeline-title">{{log.log_name}}</h4>
                        <p>{{log.description}} at <a href="javascript:void(0);">{{log.created_at | moment("ddd, MMM Do YY h:mm:ss a") }}</a></p>
                        <span class="vertical-timeline-element-date" >{{log.created_at | momentfilt }}</span>
                      </div>
                    </div>
                
              </div>
            </div>
            <a href="http://" class="btn btn-sm btn-primary center">View all</a>
          </div>
        </div> 
</template>

<script>
import moment from 'moment';
export default {
  props: {
    user_model: String,
  },
  data() {
    return {
      APloading: false,
      activity_data:{},
    }
  },
  methods: {
    getUserLogs(fil = null, url = false){
      
        let uri = url ? url : this.route('core.activity-log.user_log')
        axios
          .post(uri, {limit: 5})
          .then((res) => {
            this.activity_data = res.data;
          })
          .catch((err) => {});
        }
    },
    filters:{
      momentfilt: function(date){
        return moment(date).startOf('hour').fromNow();
      }
    },
    mounted(){
      this.getUserLogs();
    }
}
</script>

<style></style>
