# Override defaults from variables.tf here if needed for a given run.
# Left mostly empty on purpose - variables.tf already defaults everything to
# the assignment-{resource} sandbox configuration.
aws_region  = "us-east-1"
name_prefix = "assignment"

# REQUIRED: replace with a real inbox you can check. AWS sends a confirmation
# email to this address right after the first `terraform apply` - alarms will
# not deliver until you click "Confirm subscription" in that email.
alert_email = "chiahw-wm25@student.tarc.edu.my"
