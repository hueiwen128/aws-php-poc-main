variable "name_prefix" {
  description = "Prefix applied to all resource names in this module."
  type        = string
  default     = "assignment"
}

variable "aws_region" {
  description = "AWS region, used by the CloudWatch Agent config template."
  type        = string
  default     = "us-east-1"
}

variable "asg_name" {
  description = "Auto Scaling Group name the CPU alarm watches (aggregated EC2 CPUUtilization by AutoScalingGroupName dimension)."
  type        = string
}

variable "alb_arn_suffix" {
  description = "ALB ARN suffix (e.g. app/assignment-alb/xxxxx), required as a dimension for ALB/target-group CloudWatch metrics."
  type        = string
}

variable "target_group_arn_suffix" {
  description = "Target group ARN suffix (e.g. targetgroup/assignment-tg/xxxxx), required as a dimension for the UnHealthyHostCount metric."
  type        = string
}

variable "alert_email" {
  description = "Email address that receives SNS alarm notifications. AWS sends a confirmation link to this address after apply - it must be manually confirmed once before notifications will deliver."
  type        = string
}

variable "log_retention_days" {
  description = "How long to retain application logs in CloudWatch Logs."
  type        = number
  default     = 7
}

variable "cpu_alarm_threshold" {
  description = "Average ASG CPU utilization (%) that triggers the high-CPU alarm."
  type        = number
  default     = 70
}

variable "unhealthy_host_threshold" {
  description = "Number of unhealthy targets on the ALB target group that triggers the alarm."
  type        = number
  default     = 1
}
