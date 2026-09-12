# assignment-monitoring: CloudWatch logging/alarms + SNS notifications.
#
# No extra IAM policy is created here (same reasoning as the secrets module) -
# the Academy LabRole already includes broad CloudWatch Logs / CloudWatch /
# SNS permissions, and the student user's own permission boundary blocks
# iam:PutRolePolicy / iam:CreatePolicy anyway. If logs:CreateLogGroup,
# cloudwatch:PutMetricAlarm, or sns:Publish come back AccessDenied in this
# lab account, that specific resource block below is the one to comment out -
# the rest of this module (and the rest of the stack) is independent of it.

# ---------------------------------------------------------------------------
# Logging: EC2 instances ship Apache + PHP error logs here via the CloudWatch
# Agent, installed/configured by user_data.sh.tftpl (infra/modules/asg).
# ---------------------------------------------------------------------------
resource "aws_cloudwatch_log_group" "app" {
  name              = "/${var.name_prefix}/library-resource-scheduling/app"
  retention_in_days = var.log_retention_days

  tags = {
    Name = "${var.name_prefix}-app-logs"
  }
}

# ---------------------------------------------------------------------------
# Notifications: single topic, subscribed by email. AWS emails a confirmation
# link to alert_email right after apply - alarms won't actually deliver until
# that link is clicked once.
# ---------------------------------------------------------------------------
resource "aws_sns_topic" "alerts" {
  name = "${var.name_prefix}-alerts"

  tags = {
    Name = "${var.name_prefix}-alerts"
  }
}

resource "aws_sns_topic_subscription" "email" {
  topic_arn = aws_sns_topic.alerts.arn
  protocol  = "email"
  endpoint  = var.alert_email
}

# ---------------------------------------------------------------------------
# Monitoring: two alarms covering the two things that matter most for this
# stack - the fleet is overloaded, or the ALB has nowhere healthy to send
# traffic. Both publish to the same SNS topic above.
# ---------------------------------------------------------------------------

# CloudWatch automatically aggregates the standard (non-detailed-monitoring)
# per-instance AWS/EC2 CPUUtilization metric by AutoScalingGroupName - no
# custom metric or extra agent config needed for this one.
resource "aws_cloudwatch_metric_alarm" "high_cpu" {
  alarm_name          = "${var.name_prefix}-asg-high-cpu"
  alarm_description   = "Average CPU utilization across the ${var.asg_name} ASG has exceeded ${var.cpu_alarm_threshold}%."
  namespace           = "AWS/EC2"
  metric_name         = "CPUUtilization"
  dimensions = {
    AutoScalingGroupName = var.asg_name
  }
  statistic           = "Average"
  period              = 300
  evaluation_periods  = 2
  threshold           = var.cpu_alarm_threshold
  comparison_operator = "GreaterThanThreshold"
  treat_missing_data  = "notBreaching"

  alarm_actions = [aws_sns_topic.alerts.arn]
  ok_actions    = [aws_sns_topic.alerts.arn]

  tags = {
    Name = "${var.name_prefix}-asg-high-cpu"
  }
}

resource "aws_cloudwatch_metric_alarm" "unhealthy_hosts" {
  alarm_name        = "${var.name_prefix}-alb-unhealthy-hosts"
  alarm_description = "The ${var.name_prefix} ALB target group has at least ${var.unhealthy_host_threshold} unhealthy target(s)."
  namespace         = "AWS/ApplicationELB"
  metric_name       = "UnHealthyHostCount"
  dimensions = {
    TargetGroup  = var.target_group_arn_suffix
    LoadBalancer = var.alb_arn_suffix
  }
  statistic           = "Maximum"
  period              = 60
  evaluation_periods  = 3
  threshold           = var.unhealthy_host_threshold
  comparison_operator = "GreaterThanOrEqualToThreshold"
  treat_missing_data  = "notBreaching"

  alarm_actions = [aws_sns_topic.alerts.arn]
  ok_actions    = [aws_sns_topic.alerts.arn]

  tags = {
    Name = "${var.name_prefix}-alb-unhealthy-hosts"
  }
}
