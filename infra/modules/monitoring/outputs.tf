output "log_group_name" {
  description = "CloudWatch Logs group name - passed into user_data.sh.tftpl so the CloudWatch Agent knows where to ship logs."
  value       = aws_cloudwatch_log_group.app.name
}

output "sns_topic_arn" {
  description = "SNS topic ARN for alerts."
  value = aws_sns_topic.alerts.arn
}
