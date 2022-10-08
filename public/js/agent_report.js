const { createApp } = Vue
createApp({
    data() {
        return {
            agents: AGENTS,
            locationId: 0,
            locationAgents: {}
        }
    },
    mounted() {
        this.locationId = $('[name=location_id]').attr('data-value');
    },
    watch: {
        locationId() {
            this.locationAgents = this.agents[this.locationId];
        }
    },
    methods: {

    }
}).mount('#agent-report-app');
